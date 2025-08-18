#!/bin/bash

# Server Hash Scanner Script
# Processes one server at a time (local or remote via SSH)
# Usage: ./hash_scanner.sh --type <type> --dir <directory> [options]

# Exit codes:
# 0 - Success
# 1 - Invalid arguments
# 2 - Directory not found/accessible
# 3 - SSH connection failed
# 4 - Hash generation failed
# 5 - Output write failed

# Default configuration
HASH_ALGO="sha256"
OUTPUT_BASE_DIR="${OUTPUT_BASE_DIR:-/var/www/vhosts/rvbtsystem.com/httpdocs/storage/scans}"
LOG_DIR="${LOG_DIR:-/var/www/vhosts/rvbtsystem.com/httpdocs/storage/logs}"
TEMP_DIR="${TEMP_DIR:-/tmp/hash_scanner}"
SORT_OUTPUT="${SORT_OUTPUT:-yes}"  # Sort output by filename for consistency

# Colors for terminal output (optional, can be disabled in cron)
if [ -t 1 ]; then
    RED='\033[0;31m'
    GREEN='\033[0;32m'
    YELLOW='\033[1;33m'
    BLUE='\033[0;34m'
    NC='\033[0m'
else
    RED=''
    GREEN=''
    YELLOW=''
    BLUE=''
    NC=''
fi

# Logging functions
log_info() {
    echo -e "${GREEN}[INFO]${NC} $(date '+%Y-%m-%d %H:%M:%S') - $1" | tee -a "$LOG_FILE"
}

log_error() {
    echo -e "${RED}[ERROR]${NC} $(date '+%Y-%m-%d %H:%M:%S') - $1" | tee -a "$LOG_FILE" >&2
}

log_warning() {
    echo -e "${YELLOW}[WARN]${NC} $(date '+%Y-%m-%d %H:%M:%S') - $1" | tee -a "$LOG_FILE"
}

log_debug() {
    if [ "$DEBUG" = "1" ]; then
        echo -e "${BLUE}[DEBUG]${NC} $(date '+%Y-%m-%d %H:%M:%S') - $1" | tee -a "$LOG_FILE"
    fi
}

# Function to display usage
show_usage() {
    cat << EOF
Usage: $0 --type <type> --dir <directory> [options]

Required Arguments:
    --type          Server type: "Same Server" or "External Server"
    --dir           Directory path to scan
    --server-id     Server ID from database

Options for External Server:
    --host          SSH host/IP address
    --user          SSH username
    --port          SSH port (default: 22)
    --ssh-key       Path to SSH private key (default: /var/www/vhosts/rvbtsystem.com/httpdocs/storage/ssh/integrity_master_server_74.208.11.103_key)

Other Options:
    --algo          Hash algorithm: md5, sha1, sha256, sha512 (default: sha256)
    --output-dir    Base directory for output files
    --exclude       Comma-separated list of patterns to exclude
    --max-depth     Maximum directory depth to scan
    --no-sort       Don't sort output (faster for large datasets)
    --parallel      Number of parallel jobs (default: auto-detect)
    --debug         Enable debug output

Examples:
    # Local server scan
    $0 --type "Same Server" --dir "/var/www/html" --server-id 1

    # Remote server scan with default SSH key
    $0 --type "External Server" --dir "/var/www/html" --server-id 4 \\
       --host "192.168.1.100" --user "root"

    # Remote server scan with custom SSH key
    $0 --type "External Server" --dir "/var/www/html" --server-id 5 \\
       --host "192.168.1.100" --user "root" --ssh-key "/path/to/custom/key"

EOF
    exit 1
}

# Parse command line arguments
parse_arguments() {
    while [[ $# -gt 0 ]]; do
        case $1 in
            --type)
                SERVER_TYPE="$2"
                shift 2
                ;;
            --dir)
                SCAN_DIR="$2"
                shift 2
                ;;
            --server-id)
                SERVER_ID="$2"
                shift 2
                ;;
            --host)
                SSH_HOST="$2"
                shift 2
                ;;
            --user)
                SSH_USER="$2"
                shift 2
                ;;
            --port)
                SSH_PORT="$2"
                shift 2
                ;;
            --ssh-key)
                SSH_KEY="$2"
                shift 2
                ;;
            --algo)
                HASH_ALGO="$2"
                shift 2
                ;;
            --output-dir)
                OUTPUT_BASE_DIR="$2"
                shift 2
                ;;
            --exclude)
                EXCLUDE_PATTERNS="$2"
                shift 2
                ;;
            --max-depth)
                MAX_DEPTH="$2"
                shift 2
                ;;
            --no-sort)
                SORT_OUTPUT="no"
                shift
                ;;
            --parallel)
                PARALLEL_JOBS="$2"
                shift 2
                ;;
            --debug)
                DEBUG=1
                shift
                ;;
            --help|-h)
                show_usage
                ;;
            *)
                echo "Unknown option: $1"
                show_usage
                ;;
        esac
    done

    # Validate required arguments
    if [ -z "$SERVER_TYPE" ] || [ -z "$SCAN_DIR" ] || [ -z "$SERVER_ID" ]; then
        echo "Error: Missing required arguments"
        show_usage
    fi

    # Set defaults for SSH if not provided
    SSH_PORT="${SSH_PORT:-22}"
}

# Initialize environment
initialize() {
    # Create timestamp
    TIMESTAMP=$(date +"%Y%m%d_%H%M%S")
    DATE_FOLDER=$(date +"%Y-%m-%d")
    
    # Create directories
    OUTPUT_DIR="${OUTPUT_BASE_DIR}/server_${SERVER_ID}/${DATE_FOLDER}"
    mkdir -p "$OUTPUT_DIR"
    mkdir -p "$LOG_DIR"
    mkdir -p "$TEMP_DIR"
    
    # Set up log file
    LOG_FILE="${LOG_DIR}/scan_${SERVER_ID}_${TIMESTAMP}.log"
    
    # Set output files
    HASH_FILE="${OUTPUT_DIR}/${TIMESTAMP}_${HASH_ALGO}.hash"
    META_FILE="${OUTPUT_DIR}/${TIMESTAMP}.meta"
    SUMMARY_FILE="${OUTPUT_DIR}/${TIMESTAMP}.summary"
    
    # Determine hash command
    case "$HASH_ALGO" in
        md5)    HASH_CMD="md5sum" ;;
        sha1)   HASH_CMD="sha1sum" ;;
        sha256)  HASH_CMD="sha256sum" ;;
        sha512) HASH_CMD="sha512sum" ;;
        *)
            log_error "Unsupported hash algorithm: $HASH_ALGO"
            exit 1
            ;;
    esac
    
    log_info "Initialization complete"
    log_info "Server ID: $SERVER_ID"
    log_info "Server Type: $SERVER_TYPE"
    log_info "Scan Directory: $SCAN_DIR"
    log_info "Hash Algorithm: $HASH_ALGO"
    log_info "Output Directory: $OUTPUT_DIR"
}

# Build find command with exclusions
build_find_command() {
    local find_cmd="find '$SCAN_DIR' -type f"
    
    # Add max depth if specified
    if [ -n "$MAX_DEPTH" ]; then
        find_cmd="find '$SCAN_DIR' -maxdepth $MAX_DEPTH -type f"
    fi
    
    # Add exclusions if specified
    if [ -n "$EXCLUDE_PATTERNS" ]; then
        IFS=',' read -ra PATTERNS <<< "$EXCLUDE_PATTERNS"
        for pattern in "${PATTERNS[@]}"; do
            find_cmd="$find_cmd ! -path '*${pattern}*'"
        done
    fi
    
    echo "$find_cmd"
}

# Scan local directory
scan_local_directory() {
    log_info "Starting local directory scan"
    
    # Check if directory exists
    if [ ! -d "$SCAN_DIR" ]; then
        log_error "Directory does not exist: $SCAN_DIR"
        exit 2
    fi
    
    # Check if directory is readable
    if [ ! -r "$SCAN_DIR" ]; then
        log_error "Directory is not readable: $SCAN_DIR"
        exit 2
    fi
    
    # Build find command
    local find_cmd=$(build_find_command)
    log_debug "Find command: $find_cmd"
    
    # Determine number of CPU cores for parallel processing
    local num_cores=$(nproc 2>/dev/null || sysctl -n hw.ncpu 2>/dev/null || echo "4")
    local parallel_jobs="${PARALLEL_JOBS:-$((num_cores * 2))}"  # Use 2x cores for I/O bound operations
    log_info "Using $parallel_jobs parallel jobs for hash generation"
    
    # Use parallel processing with xargs for speed
    log_info "Generating hashes..."
    
    # Process files in parallel, strip base directory from paths
    if [[ "$SORT_OUTPUT" == "yes" ]]; then
        # Sort by filename (second column) for consistent output
        eval "$find_cmd" -print0 2>/dev/null | \
            xargs -0 -r -P "$parallel_jobs" -n 50 $HASH_CMD 2>/dev/null | \
            sed "s|  $SCAN_DIR/|  |" | \
            sort -k2 > "$HASH_FILE"
    else
        # No sorting (faster)
        eval "$find_cmd" -print0 2>/dev/null | \
            xargs -0 -r -P "$parallel_jobs" -n 50 $HASH_CMD 2>/dev/null | \
            sed "s|  $SCAN_DIR/|  |" > "$HASH_FILE"
    fi
    
    # Get final counts
    local file_count=$(wc -l < "$HASH_FILE" 2>/dev/null || echo "0")
    
    log_info "Local scan completed. Files hashed: $file_count"
    
    # Return file count for summary
    echo "$file_count"
}

# Scan remote directory via SSH
scan_remote_directory() {
    log_info "Starting remote directory scan via SSH"
    log_info "Connecting to $SSH_USER@$SSH_HOST:$SSH_PORT"
    
    # Prepare SSH command with key authentication only
    local ssh_opts="-o ConnectTimeout=10 -o BatchMode=yes -o StrictHostKeyChecking=no -o PasswordAuthentication=no"
    local ssh_cmd="ssh $ssh_opts -p $SSH_PORT -i '$SSH_KEY'"
    
    log_info "Using SSH key authentication: $SSH_KEY"
    
    ssh_cmd="$ssh_cmd $SSH_USER@$SSH_HOST"
    
    # Test SSH connection
    log_info "Testing SSH connection..."
    if ! eval "$ssh_cmd 'echo CONNECTION_OK'" | grep -q "CONNECTION_OK"; then
        log_error "Failed to establish SSH connection to $SSH_USER@$SSH_HOST:$SSH_PORT"
        log_error "Please ensure:"
        log_error "  1. SSH key exists and is readable: $SSH_KEY"
        log_error "  2. SSH key is authorized on remote server"
        log_error "  3. Remote host is reachable"
        log_error "  4. SSH service is running on port $SSH_PORT"
        exit 3
    fi
    log_info "SSH connection successful"
    
    # Build remote find command
    local find_cmd=$(build_find_command)
    
    # Determine number of CPU cores on remote system
    local remote_cores=$(eval "$ssh_cmd 'nproc 2>/dev/null || echo 4'")
    local parallel_jobs=$((remote_cores * 2))
    log_info "Remote system has $remote_cores cores, using $parallel_jobs parallel jobs"
    
    # Create remote scanning script with parallel processing
    local remote_script=$(cat << 'REMOTE_SCRIPT'
#!/bin/bash
SCAN_DIR="$1"
HASH_CMD="$2"
FIND_CMD="$3"
PARALLEL_JOBS="$4"
SORT_OUTPUT="$5"

# Check if directory exists
if [ ! -d "$SCAN_DIR" ]; then
    echo "ERROR: Directory does not exist: $SCAN_DIR" >&2
    exit 1
fi

# Check if hash command exists
if ! command -v $HASH_CMD &> /dev/null; then
    echo "ERROR: Hash command not found: $HASH_CMD" >&2
    exit 1
fi

# Process files in parallel using xargs, strip base directory from output
if [ "$SORT_OUTPUT" = "yes" ]; then
    eval "$FIND_CMD" -print0 2>/dev/null | \
        xargs -0 -r -P "$PARALLEL_JOBS" -n 50 $HASH_CMD 2>/dev/null | \
        sed "s|  $SCAN_DIR/|  |" | \
        sort -k2
else
    eval "$FIND_CMD" -print0 2>/dev/null | \
        xargs -0 -r -P "$PARALLEL_JOBS" -n 50 $HASH_CMD 2>/dev/null | \
        sed "s|  $SCAN_DIR/|  |"
fi

REMOTE_SCRIPT
)
    
    # Execute remote scan with parallel processing
    log_info "Executing remote scan with parallel processing..."
    eval "$ssh_cmd 'bash -s' '$SCAN_DIR' '$HASH_CMD' '$find_cmd' '$parallel_jobs' '$SORT_OUTPUT'" << EOF > "$HASH_FILE" 2> "${TEMP_DIR}/remote_stderr.tmp"
$remote_script
EOF
    
    if [ $? -ne 0 ]; then
        log_error "Remote scan failed"
        if [ -s "${TEMP_DIR}/remote_stderr.tmp" ]; then
            cat "${TEMP_DIR}/remote_stderr.tmp" | while read line; do
                log_error "Remote: $line"
            done
        fi
        exit 4
    fi
    
    # Get file count
    local file_count=$(wc -l < "$HASH_FILE" 2>/dev/null || echo "0")
    
    log_info "Remote scan completed. Files hashed: $file_count"
    
    # Return file count for summary
    echo "$file_count"
}

# Generate metadata file
generate_metadata() {
    local file_count=$1
    local scan_duration=$2
    
    cat > "$META_FILE" << EOF
{
    "server_id": "$SERVER_ID",
    "server_type": "$SERVER_TYPE",
    "scan_directory": "$SCAN_DIR",
    "hash_algorithm": "$HASH_ALGO",
    "timestamp": "$TIMESTAMP",
    "date": "$(date)",
    "scan_duration_seconds": $scan_duration,
    "total_files": $file_count,
    "hash_file": "$HASH_FILE",
    "host": "${SSH_HOST:-null}",
    "user": "${SSH_USER:-null}",
    "port": ${SSH_PORT:-null}
}
EOF
    
    log_info "Metadata file created: $META_FILE"
}

# Generate summary file
generate_summary() {
    local file_count=$1
    local scan_duration=$2
    
    cat > "$SUMMARY_FILE" << EOF
SCAN SUMMARY
============
Server ID: $SERVER_ID
Server Type: $SERVER_TYPE
Directory: $SCAN_DIR
Algorithm: $HASH_ALGO
Timestamp: $TIMESTAMP
Duration: ${scan_duration} seconds
Total Files: $file_count
Status: SUCCESS

Output Files:
- Hashes: $HASH_FILE
- Metadata: $META_FILE
- Log: $LOG_FILE
EOF
    
    log_info "Summary file created: $SUMMARY_FILE"
}

# Cleanup function
cleanup() {
    log_debug "Cleaning up temporary files..."
    rm -f "${TEMP_DIR}/hashes_${SERVER_ID}_${TIMESTAMP}.tmp"
    rm -f "${TEMP_DIR}/remote_stderr.tmp"
}

# Main execution
main() {
    local start_time=$(date +%s)
    
    # Parse arguments
    parse_arguments "$@"
    
    # Initialize environment
    initialize
    
    # Perform scan based on server type
    local file_count=0
    
    if [ "$SERVER_TYPE" = "Same Server" ]; then
        file_count=$(scan_local_directory)
    elif [ "$SERVER_TYPE" = "External Server" ]; then
        file_count=$(scan_remote_directory)
    else
        log_error "Unknown server type: $SERVER_TYPE"
        exit 1
    fi
    
    # Calculate scan duration
    local end_time=$(date +%s)
    local scan_duration=$((end_time - start_time))
    
    # Generate metadata and summary
    generate_metadata "$file_count" "$scan_duration"
    generate_summary "$file_count" "$scan_duration"
    
    # Cleanup
    cleanup
    
    # Final output for PHP integration
    log_info "Scan completed successfully"
    echo "SUCCESS|$SERVER_ID|$file_count|$scan_duration|$HASH_FILE|$META_FILE"
    
    exit 0
}

# Set up trap for cleanup on exit
trap cleanup EXIT

# Run main function
main "$@"