#!/bin/bash

# System Hash Scanner Script - Single System Focus
# Processes one system at a time using database configuration
# Usage: ./hash_scanner.sh --system-id <id> [options]

# Exit codes:
# 0 - Success
# 1 - Invalid arguments
# 2 - Database connection failed
# 3 - System not found or inaccessible
# 4 - SSH connection failed
# 5 - Hash generation failed

# Default configuration
HASH_ALGO="sha256"
OUTPUT_BASE_DIR="${OUTPUT_BASE_DIR:-/var/www/vhosts/rvbtsystem.com/httpdocs/storage/scans}"
LOG_DIR="${LOG_DIR:-/var/www/vhosts/rvbtsystem.com/httpdocs/storage/logs}"
TEMP_DIR="${TEMP_DIR:-/tmp/hash_scanner}"
DB_CONFIG_FILE="${DB_CONFIG_FILE:-/var/www/vhosts/rvbtsystem.com/httpdocs/.env}"
SORT_OUTPUT="yes"

# Colors for terminal output
if [ -t 1 ]; then
    RED='\033[0;31m'
    GREEN='\033[0;32m'
    YELLOW='\033[1;33m'
    BLUE='\033[0;34m'
    NC='\033[0m'
else
    RED='' GREEN='' YELLOW='' BLUE='' NC=''
fi

# Logging functions - log messages go to stderr, only return values go to stdout
log_info() {
    local msg="${GREEN}[INFO]${NC} $(date '+%Y-%m-%d %H:%M:%S') - $1"
    echo -e "$msg" >&2
    if [ -n "$LOG_FILE" ]; then
        echo -e "$msg" >> "$LOG_FILE"
    fi
}

log_error() {
    local msg="${RED}[ERROR]${NC} $(date '+%Y-%m-%d %H:%M:%S') - $1"
    echo -e "$msg" >&2
    if [ -n "$LOG_FILE" ]; then
        echo -e "$msg" >> "$LOG_FILE"
    fi
}

log_warning() {
    local msg="${YELLOW}[WARN]${NC} $(date '+%Y-%m-%d %H:%M:%S') - $1"
    echo -e "$msg" >&2
    if [ -n "$LOG_FILE" ]; then
        echo -e "$msg" >> "$LOG_FILE"
    fi
}

log_debug() {
    if [ "$DEBUG" = "1" ]; then
        local msg="${BLUE}[DEBUG]${NC} $(date '+%Y-%m-%d %H:%M:%S') - $1"
        echo -e "$msg" >&2
        if [ -n "$LOG_FILE" ]; then
            echo -e "$msg" >> "$LOG_FILE"
        fi
    fi
}

# Show usage
show_usage() {
    cat << EOF
Usage: $0 --system-id <id> [options]

Required Arguments:
    --system-id     System ID from database

Options:
    --algo          Hash algorithm: md5, sha1, sha256, sha512 (default: sha256)
    --exclude       Comma-separated list of patterns to exclude
    --max-depth     Maximum directory depth to scan
    --no-sort       Don't sort output (faster for large datasets)
    --parallel      Number of parallel jobs (default: auto-detect)
    --debug         Enable debug output

Examples:
    $0 --system-id 5
    $0 --system-id 5 --exclude "*.log,temp*,cache/*"
    $0 --system-id 5 --algo sha1 --debug

EOF
    exit 1
}

# Parse database configuration
parse_db_config() {
    if [ ! -f "$DB_CONFIG_FILE" ]; then
        log_error "Database configuration file not found: $DB_CONFIG_FILE"
        exit 2
    fi

    # Convert Windows line endings and parse .env file
    sed -i 's/\r$//' "$DB_CONFIG_FILE" 2>/dev/null

    while IFS='=' read -r key value; do
        [[ $key =~ ^[[:space:]]*# ]] && continue
        [[ -z $key ]] && continue
        
        value=$(echo "$value" | sed 's/^["'\'']\|["'\'']$//g')
        
        case $key in
            DB_HOST) DB_HOST="$value" ;;
            DB_PORT) DB_PORT="$value" ;;
            DB_DATABASE) DB_NAME="$value" ;;
            DB_USERNAME) DB_USER="$value" ;;
            DB_PASSWORD) DB_PASS="$value" ;;
        esac
    done < "$DB_CONFIG_FILE"
    
    DB_HOST="${DB_HOST:-localhost}"
    DB_PORT="${DB_PORT:-3306}"
    
    if [ -z "$DB_NAME" ] || [ -z "$DB_USER" ]; then
        log_error "Database credentials missing in $DB_CONFIG_FILE"
        exit 2
    fi
    
    log_debug "Database config loaded: $DB_USER@$DB_HOST:$DB_PORT/$DB_NAME"
}

# Get system information from database
get_system_info() {
    local system_id=$1
    
    local query="SELECT 
        s.id as system_id,
        s.name as system_name,
        s.directory_path,
        s.exclude_patterns,
        srv.host,
        srv.username,
        srv.private_key,
        srv.port,
        srv.server_type
    FROM systems s 
    JOIN servers srv ON s.server_id = srv.id 
    WHERE s.id = $system_id AND s.deleted_at IS NULL"
    
    log_debug "Querying system ID: $system_id"
    
    local result=$(mysql -h"$DB_HOST" -P"$DB_PORT" -u"$DB_USER" -p"$DB_PASS" -D"$DB_NAME" -se "$query" 2>/dev/null)
    
    if [ -z "$result" ]; then
        log_error "System ID $system_id not found in database"
        exit 3
    fi
    
    IFS=$'\t' read -r SYSTEM_ID SYSTEM_NAME DIRECTORY_PATH EXCLUDE_PATTERNS_DB SERVER_HOST SERVER_USER SERVER_KEY SERVER_PORT SERVER_TYPE <<< "$result"
    
    log_info "System loaded: $SYSTEM_NAME (ID: $SYSTEM_ID)"
    log_info "Directory: $DIRECTORY_PATH"
    log_info "Server: $SERVER_USER@$SERVER_HOST:$SERVER_PORT ($SERVER_TYPE)"
}

# Parse command line arguments
parse_arguments() {
    while [[ $# -gt 0 ]]; do
        case $1 in
            --system-id) INPUT_SYSTEM_ID="$2"; shift 2 ;;
            --algo) HASH_ALGO="$2"; shift 2 ;;
            --exclude) EXCLUDE_PATTERNS="$2"; shift 2 ;;
            --max-depth) MAX_DEPTH="$2"; shift 2 ;;
            --no-sort) SORT_OUTPUT="no"; shift ;;
            --parallel) PARALLEL_JOBS="$2"; shift 2 ;;
            --debug) DEBUG=1; shift ;;
            --help|-h) show_usage ;;
            *) echo "Unknown option: $1"; show_usage ;;
        esac
    done

    if [ -z "$INPUT_SYSTEM_ID" ]; then
        echo "Error: --system-id is required"
        show_usage
    fi
}

# Initialize environment
initialize() {
    TIMESTAMP=$(date +"%Y%m%d_%H%M%S")
    DATE_FOLDER=$(date +"%Y-%m-%d")
    
    OUTPUT_DIR="${OUTPUT_BASE_DIR}/system_${SYSTEM_ID}/${DATE_FOLDER}"
    mkdir -p "$OUTPUT_DIR" "$LOG_DIR" "$TEMP_DIR"
    
    LOG_FILE="${LOG_DIR}/system_${SYSTEM_ID}_${TIMESTAMP}.log"
    HASH_FILE="${OUTPUT_DIR}/${TIMESTAMP}_${HASH_ALGO}.hash"
    META_FILE="${OUTPUT_DIR}/${TIMESTAMP}.meta"
    SUMMARY_FILE="${OUTPUT_DIR}/${TIMESTAMP}.summary"
    
    case "$HASH_ALGO" in
        md5) HASH_CMD="md5sum" ;;
        sha1) HASH_CMD="sha1sum" ;;
        sha256) HASH_CMD="sha256sum" ;;
        sha512) HASH_CMD="sha512sum" ;;
        *) log_error "Unsupported hash algorithm: $HASH_ALGO"; exit 1 ;;
    esac
    
    # Use CLI exclusions or fall back to database patterns
    if [ -z "$EXCLUDE_PATTERNS" ] && [ -n "$EXCLUDE_PATTERNS_DB" ] && [ "$EXCLUDE_PATTERNS_DB" != "[]" ] && [ "$EXCLUDE_PATTERNS_DB" != "null" ]; then
        EXCLUDE_PATTERNS="$EXCLUDE_PATTERNS_DB"
    fi
    
    log_info "Initialization complete"
    log_info "Hash Algorithm: $HASH_ALGO, Output: $OUTPUT_DIR"
    [ -n "$EXCLUDE_PATTERNS" ] && log_info "Exclusions: $EXCLUDE_PATTERNS"
}

# Build find command with exclusions
build_find_command() {
    local find_cmd="find '$DIRECTORY_PATH' -type f"
    
    if [ -n "$MAX_DEPTH" ]; then
        find_cmd="find '$DIRECTORY_PATH' -maxdepth $MAX_DEPTH -type f"
    fi
    
    if [ -n "$EXCLUDE_PATTERNS" ] && [ "$EXCLUDE_PATTERNS" != "[]" ] && [ "$EXCLUDE_PATTERNS" != "null" ]; then
        IFS=',' read -ra PATTERNS <<< "$EXCLUDE_PATTERNS"
        for pattern in "${PATTERNS[@]}"; do
            pattern=$(echo "$pattern" | sed 's/^[[:space:]]*//;s/[[:space:]]*$//')
            # Skip empty patterns
            [ -n "$pattern" ] && find_cmd="$find_cmd ! -path '*${pattern}*'"
        done
    fi
    
    echo "$find_cmd"
}

# Scan local directory
scan_local_directory() {
    log_info "Starting local directory scan"
    
    if [ ! -d "$DIRECTORY_PATH" ]; then
        log_error "Directory does not exist: $DIRECTORY_PATH"
        echo "0"; return 1
    fi
    
    if [ ! -r "$DIRECTORY_PATH" ]; then
        log_error "Directory is not readable: $DIRECTORY_PATH"
        echo "0"; return 1
    fi
    
    local find_cmd=$(build_find_command)
    log_debug "Find command: $find_cmd"
    
    local num_cores=$(nproc 2>/dev/null || echo "4")
    local parallel_jobs="${PARALLEL_JOBS:-$((num_cores * 2))}"
    log_info "Using $parallel_jobs parallel jobs"
    
    # Ensure directory path ends with / for proper stripping
    local dir_with_slash="$DIRECTORY_PATH"
    [[ ! "$dir_with_slash" =~ /$ ]] && dir_with_slash="$dir_with_slash/"
    
    log_info "Generating hashes..."
    
    if [[ "$SORT_OUTPUT" == "yes" ]]; then
        eval "$find_cmd" -print0 2>/dev/null | \
            xargs -0 -r -P "$parallel_jobs" -n 50 $HASH_CMD 2>/dev/null | \
            sed "s|  $dir_with_slash|  |g" | \
            sort -k2 > "$HASH_FILE"
    else
        eval "$find_cmd" -print0 2>/dev/null | \
            xargs -0 -r -P "$parallel_jobs" -n 50 $HASH_CMD 2>/dev/null | \
            sed "s|  $dir_with_slash|  |g" > "$HASH_FILE"
    fi
    
    local file_count=$(wc -l < "$HASH_FILE" 2>/dev/null || echo "0")
    log_info "Local scan completed. Files hashed: $file_count"
    
    echo "$file_count"
}

# Scan remote directory via SSH
scan_remote_directory() {
    log_info "Starting remote directory scan via SSH"
    log_info "Connecting to $SERVER_USER@$SERVER_HOST:$SERVER_PORT"
    
    # Use the provided SSH key file path
    local ssh_key_file="/var/www/vhosts/rvbtsystem.com/httpdocs/storage/ssh/ssh_key"
    
    # Check if SSH key file exists
    if [ ! -f "$ssh_key_file" ]; then
        log_error "SSH private key file not found: $ssh_key_file"
        echo "0"; return 1
    fi
    
    # Ensure proper permissions
    chmod 600 "$ssh_key_file"
    log_debug "Using SSH key file: $ssh_key_file"
    
    # Prepare SSH command
    local ssh_opts="-o ConnectTimeout=10 -o BatchMode=yes -o StrictHostKeyChecking=no -o PasswordAuthentication=no"
    local ssh_cmd="ssh $ssh_opts -p $SERVER_PORT -i '$ssh_key_file' $SERVER_USER@$SERVER_HOST"
    
    # Test SSH connection
    log_info "Testing SSH connection..."
    if ! eval "$ssh_cmd 'echo CONNECTION_OK'" 2>/dev/null | grep -q "CONNECTION_OK"; then
        log_error "Failed to establish SSH connection"
        log_error "Command used: $ssh_cmd"
        echo "0"; return 1
    fi
    log_info "SSH connection successful"
    
    # Get remote system specs
    local find_cmd=$(build_find_command)
    local remote_cores=$(eval "$ssh_cmd 'nproc 2>/dev/null || echo 4'" 2>/dev/null)
    local parallel_jobs=$((remote_cores * 2))
    log_info "Remote system: $remote_cores cores, using $parallel_jobs parallel jobs"
    
    # Create and execute remote scanning script
    log_info "Executing remote scan..."
    
    local remote_script='#!/bin/bash
DIRECTORY_PATH="$1"
HASH_CMD="$2"
FIND_CMD="$3"
PARALLEL_JOBS="$4"
SORT_OUTPUT="$5"

if [ ! -d "$DIRECTORY_PATH" ]; then
    echo "ERROR: Directory does not exist: $DIRECTORY_PATH" >&2
    exit 1
fi

if ! command -v $HASH_CMD &> /dev/null; then
    echo "ERROR: Hash command not found: $HASH_CMD" >&2
    exit 1
fi

DIR_WITH_SLASH="$DIRECTORY_PATH"
[[ ! "$DIR_WITH_SLASH" =~ /$ ]] && DIR_WITH_SLASH="$DIR_WITH_SLASH/"

if [ "$SORT_OUTPUT" = "yes" ]; then
    eval "$FIND_CMD" -print0 2>/dev/null | \
        xargs -0 -r -P "$PARALLEL_JOBS" -n 50 $HASH_CMD 2>/dev/null | \
        sed "s|  $DIR_WITH_SLASH|  |g" | \
        sort -k2
else
    eval "$FIND_CMD" -print0 2>/dev/null | \
        xargs -0 -r -P "$PARALLEL_JOBS" -n 50 $HASH_CMD 2>/dev/null | \
        sed "s|  $DIR_WITH_SLASH|  |g"
fi'
    
    if ! eval "$ssh_cmd 'bash -s' '$DIRECTORY_PATH' '$HASH_CMD' '$find_cmd' '$parallel_jobs' '$SORT_OUTPUT'" << EOF > "$HASH_FILE" 2> "${TEMP_DIR}/remote_stderr.tmp"; then
$remote_script
EOF
        log_error "Remote scan failed"
        [ -s "${TEMP_DIR}/remote_stderr.tmp" ] && cat "${TEMP_DIR}/remote_stderr.tmp" | while read line; do
            log_error "Remote: $line"
        done
        echo "0"; return 1
    fi
    
    local file_count=$(wc -l < "$HASH_FILE" 2>/dev/null || echo "0")
    log_info "Remote scan completed. Files hashed: $file_count"
    
    echo "$file_count"
}

# Generate metadata file
generate_metadata() {
    local file_count=$1
    local scan_duration=$2
    
    cat > "$META_FILE" << EOF
{
    "system_id": $SYSTEM_ID,
    "system_name": "$SYSTEM_NAME",
    "directory_path": "$DIRECTORY_PATH",
    "server_type": "$SERVER_TYPE",
    "hash_algorithm": "$HASH_ALGO",
    "timestamp": "$TIMESTAMP",
    "date": "$(date)",
    "scan_duration_seconds": $scan_duration,
    "total_files": $file_count,
    "hash_file": "$HASH_FILE",
    "exclusion_patterns": "$EXCLUDE_PATTERNS",
    "server_host": "$SERVER_HOST",
    "server_user": "$SERVER_USER"
}
EOF
    
    log_info "Metadata file created: $META_FILE"
}

# Generate summary file
generate_summary() {
    local file_count=$1
    local scan_duration=$2
    
    cat > "$SUMMARY_FILE" << EOF
SYSTEM SCAN SUMMARY
===================
System: $SYSTEM_NAME (ID: $SYSTEM_ID)
Directory: $DIRECTORY_PATH
Server: $SERVER_USER@$SERVER_HOST ($SERVER_TYPE)
Algorithm: $HASH_ALGO
Timestamp: $TIMESTAMP
Duration: ${scan_duration} seconds
Total Files: $file_count
Status: SUCCESS

Output Files:
- Hashes: $HASH_FILE
- Metadata: $META_FILE
- Log: $LOG_FILE

Exclusions: ${EXCLUDE_PATTERNS:-None}
EOF
    
    log_info "Summary file created: $SUMMARY_FILE"
}

# Cleanup function
cleanup() {
    log_debug "Cleaning up temporary files..."
    rm -f "${TEMP_DIR}/remote_stderr.tmp"
    rm -f "${TEMP_DIR}/ssh_key_${SYSTEM_ID}.pem" 2>/dev/null
}

# Main execution
main() {
    local start_time=$(date +%s)
    
    parse_arguments "$@"
    parse_db_config
    get_system_info "$INPUT_SYSTEM_ID"
    initialize
    
    local file_count
    if [ "$SERVER_TYPE" = "local" ]; then
        file_count=$(scan_local_directory)
    else
        file_count=$(scan_remote_directory)
    fi
    
    # Validate and clean file count
    file_count=$(echo "$file_count" | tail -n1 | grep -o '^[0-9]\+' || echo "0")
    
    if [ "$file_count" -eq 0 ]; then
        log_warning "No files were hashed - check directory path and exclusions"
    fi
    
    local end_time=$(date +%s)
    local scan_duration=$((end_time - start_time))
    
    generate_metadata "$file_count" "$scan_duration"
    generate_summary "$file_count" "$scan_duration"
    
    log_info "Scan completed successfully"
    echo "SUCCESS|$SYSTEM_ID|$file_count|$scan_duration|$HASH_FILE|$META_FILE"
    
    exit 0
}

# Set up cleanup trap and run
trap cleanup EXIT
main "$@"