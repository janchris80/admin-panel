#!/bin/bash

# Diff Checker Script - Compare one source against multiple target hash files
# Pure bash implementation for speed and no dependencies

# Configuration
OUTPUT_BASE_DIR="${OUTPUT_BASE_DIR:-/var/www/vhosts/rvbtsystem.com/httpdocs/storage/diffs}"
TEMP_DIR="${TEMP_DIR:-/tmp/diff_checker}"
MAX_PARALLEL="${MAX_PARALLEL:-4}"  # Max parallel comparisons

# Global variables
WORKFLOW_ID=""
SOURCE_FILE=""
SOURCE_NAME=""
TARGET_FILES=()
TARGET_NAMES=()
OUTPUT_DIR=""
STATUS_FILE=""
START_TIME=""

# Exit codes
# 0 - Success
# 1 - Invalid arguments
# 2 - Source file not found
# 3 - No valid target files
# 4 - Output directory creation failed
# 5 - Comparison failed

# Colors for terminal output (disabled in non-interactive mode)
if [ -t 1 ]; then
    GREEN='\033[0;32m'
    YELLOW='\033[1;33m'
    RED='\033[0;31m'
    NC='\033[0m'
else
    GREEN=''
    YELLOW=''
    RED=''
    NC=''
fi

# Logging functions
log_info() {
    echo -e "${GREEN}[INFO]${NC} $(date '+%Y-%m-%d %H:%M:%S') - $1" >&2
}

log_error() {
    echo -e "${RED}[ERROR]${NC} $(date '+%Y-%m-%d %H:%M:%S') - $1" >&2
}

log_warning() {
    echo -e "${YELLOW}[WARN]${NC} $(date '+%Y-%m-%d %H:%M:%S') - $1" >&2
}

# Show usage
usage() {
    cat << EOF
Usage: $0 --source <hash_file> --targets <files> --workflow-id <id> [options]

Required Arguments:
    --source FILE           Source/master hash file path
    --source-name NAME      Source server name (e.g., "master")
    --targets FILES         Comma-separated list of target hash files
    --target-names NAMES    Comma-separated list of target server names
    --workflow-id ID        Workflow ID for tracking

Optional Arguments:
    --targets-file FILE     File containing list of target hash files (one per line)
    --output-dir DIR        Output directory (default: $OUTPUT_BASE_DIR/WORKFLOW_ID)
    --parallel N            Max parallel comparisons (default: $MAX_PARALLEL)
    --skip-identical        Don't save identical files list (saves space)
    --help, -h              Show this help message

Examples:
    # Compare master against two targets
    $0 --source /storage/scans/master.sha256 --source-name master \\
       --targets "/storage/scans/stage2.sha256,/storage/scans/stage3.sha256" \\
       --target-names "stage2,stage3" \\
       --workflow-id 0d363c5995c6

    # Using a targets file
    $0 --source /storage/scans/master.sha256 --source-name master \\
       --targets-file /tmp/targets.txt \\
       --target-names "stage2,stage3,pit" \\
       --workflow-id 0d363c5995c6

Output Structure:
    /storage/diffs/WORKFLOW_ID/
    ├── .status.json                    # Status for PHP monitoring
    ├── summary.json                    # Overall summary
    ├── master_vs_stage2/
    │   ├── summary.json                # Comparison statistics
    │   ├── modified.txt                # Files with different hashes
    │   ├── added.txt                   # Files only in target
    │   ├── deleted.txt                 # Files only in source
    │   └── identical.txt               # Files with same hash (optional)
    └── master_vs_stage3/
        └── ...

EOF
    exit "${1:-0}"
}

# Parse command line arguments
parse_arguments() {
    while [[ $# -gt 0 ]]; do
        case $1 in
            --source)
                SOURCE_FILE="$2"
                shift 2
                ;;
            --source-name)
                SOURCE_NAME="$2"
                shift 2
                ;;
            --targets)
                IFS=',' read -ra TARGET_FILES <<< "$2"
                shift 2
                ;;
            --target-names)
                IFS=',' read -ra TARGET_NAMES <<< "$2"
                shift 2
                ;;
            --targets-file)
                if [[ -f "$2" ]]; then
                    while IFS= read -r line; do
                        [[ -n "$line" ]] && TARGET_FILES+=("$line")
                    done < "$2"
                fi
                shift 2
                ;;
            --workflow-id)
                WORKFLOW_ID="$2"
                shift 2
                ;;
            --output-dir)
                OUTPUT_DIR="$2"
                shift 2
                ;;
            --parallel)
                MAX_PARALLEL="$2"
                shift 2
                ;;
            --skip-identical)
                SKIP_IDENTICAL="yes"
                shift
                ;;
            --help|-h)
                usage 0
                ;;
            *)
                echo "Unknown option: $1"
                usage 1
                ;;
        esac
    done

    # Validate required arguments
    if [[ -z "$SOURCE_FILE" ]]; then
        log_error "Source file is required (--source)"
        usage 1
    fi

    if [[ -z "$SOURCE_NAME" ]]; then
        log_error "Source name is required (--source-name)"
        usage 1
    fi

    if [[ ${#TARGET_FILES[@]} -eq 0 ]]; then
        log_error "At least one target file is required (--targets or --targets-file)"
        usage 1
    fi

    if [[ ${#TARGET_NAMES[@]} -eq 0 ]]; then
        log_error "Target names are required (--target-names)"
        usage 1
    fi

    if [[ ${#TARGET_FILES[@]} -ne ${#TARGET_NAMES[@]} ]]; then
        log_error "Number of target files (${#TARGET_FILES[@]}) must match number of target names (${#TARGET_NAMES[@]})"
        usage 1
    fi

    if [[ -z "$WORKFLOW_ID" ]]; then
        log_error "Workflow ID is required (--workflow-id)"
        usage 1
    fi

    # Set default output directory if not specified
    if [[ -z "$OUTPUT_DIR" ]]; then
        OUTPUT_DIR="$OUTPUT_BASE_DIR/$WORKFLOW_ID"
    fi
}

# Validate inputs
validate_inputs() {
    # Check source file exists
    if [[ ! -f "$SOURCE_FILE" ]]; then
        log_error "Source file not found: $SOURCE_FILE"
        exit 2
    fi

    if [[ ! -r "$SOURCE_FILE" ]]; then
        log_error "Source file not readable: $SOURCE_FILE"
        exit 2
    fi

    # Check target files exist
    local valid_targets=()
    local valid_names=()
    for i in "${!TARGET_FILES[@]}"; do
        if [[ -f "${TARGET_FILES[$i]}" && -r "${TARGET_FILES[$i]}" ]]; then
            valid_targets+=("${TARGET_FILES[$i]}")
            valid_names+=("${TARGET_NAMES[$i]}")
        else
            log_warning "Target file not found or not readable: ${TARGET_FILES[$i]} (${TARGET_NAMES[$i]})"
        fi
    done

    if [[ ${#valid_targets[@]} -eq 0 ]]; then
        log_error "No valid target files found"
        exit 3
    fi

    # Update arrays with valid targets only
    TARGET_FILES=("${valid_targets[@]}")
    TARGET_NAMES=("${valid_names[@]}")

    log_info "Valid targets: ${#TARGET_FILES[@]} files"
}

# Initialize environment
initialize() {
    # Create output directory
    if ! mkdir -p "$OUTPUT_DIR"; then
        log_error "Failed to create output directory: $OUTPUT_DIR"
        exit 4
    fi

    # Create temp directory
    mkdir -p "$TEMP_DIR"

    # Set status file path
    STATUS_FILE="$OUTPUT_DIR/.status.json"

    # Record start time
    START_TIME=$(date +%s)

    log_info "Workflow ID: $WORKFLOW_ID"
    log_info "Source: $SOURCE_NAME ($SOURCE_FILE)"
    log_info "Targets: ${TARGET_NAMES[*]}"
    log_info "Output: $OUTPUT_DIR"
}

# Create status file for PHP monitoring
create_status_file() {
    local status="$1"
    local completed="${2:-0}"
    local current="${3:-}"

    cat > "$STATUS_FILE" << EOF
{
  "workflow_id": "$WORKFLOW_ID",
  "status": "$status",
  "source": "$SOURCE_NAME",
  "source_file": "$SOURCE_FILE",
  "total_targets": ${#TARGET_FILES[@]},
  "completed": $completed,
  "current": "$current",
  "started": "$(date -u +"%Y-%m-%dT%H:%M:%SZ")",
  "updated": "$(date -u +"%Y-%m-%dT%H:%M:%SZ")"
}
EOF
}

# Update status file
update_status() {
    create_status_file "$@"
}

# Compare two hash files
compare_files() {
    local source="$1"
    local source_name="$2"
    local target="$3"
    local target_name="$4"
    local output_subdir="$5"

    log_info "Comparing $source_name vs $target_name"

    # Create output subdirectory
    local comp_dir="$output_subdir"
    mkdir -p "$comp_dir"

    # Create temporary sorted files for comparison
    local temp_source="$TEMP_DIR/${source_name}_sorted_$$"
    local temp_target="$TEMP_DIR/${target_name}_sorted_$$"

    # Sort files by filename (second column) for consistent comparison
    sort -k2 "$source" > "$temp_source" 2>/dev/null
    sort -k2 "$target" > "$temp_target" 2>/dev/null

    # Count total files
    local source_count=$(wc -l < "$temp_source")
    local target_count=$(wc -l < "$temp_target")

    # Extract just filenames for finding added/deleted
    cut -d' ' -f3- "$temp_source" > "${temp_source}.files"
    cut -d' ' -f3- "$temp_target" > "${temp_target}.files"

    # Find deleted files (in source but not in target)
    comm -23 "${temp_source}.files" "${temp_target}.files" > "$comp_dir/deleted.txt"
    local deleted_count=$(wc -l < "$comp_dir/deleted.txt")

    # Find added files (in target but not in source)
    comm -13 "${temp_source}.files" "${temp_target}.files" > "$comp_dir/added.txt"
    local added_count=$(wc -l < "$comp_dir/added.txt")

    # Find common files and check for modifications
    comm -12 "${temp_source}.files" "${temp_target}.files" > "${temp_source}.common"

    # Check for modified files (different hash for same filename)
    > "$comp_dir/modified.txt"
    local modified_count=0
    local identical_count=0

    # Process common files to find modifications
    while IFS= read -r filename; do
        # Get hash from source
        source_hash=$(grep " $filename$" "$temp_source" | cut -d' ' -f1)
        # Get hash from target
        target_hash=$(grep " $filename$" "$temp_target" | cut -d' ' -f1)

        if [[ "$source_hash" != "$target_hash" ]]; then
            echo "$filename" >> "$comp_dir/modified.txt"
            ((modified_count++))
        else
            if [[ "$SKIP_IDENTICAL" != "yes" ]]; then
                echo "$filename" >> "$comp_dir/identical.txt"
            fi
            ((identical_count++))
        fi
    done < "${temp_source}.common"

    # Calculate percentages
    local total_unique=$((source_count > target_count ? source_count : target_count))
    if [[ $total_unique -gt 0 ]]; then
        local identical_percent=$(( (identical_count * 100) / total_unique ))
        local modified_percent=$(( (modified_count * 100) / total_unique ))
        local added_percent=$(( (added_count * 100) / total_unique ))
        local deleted_percent=$(( (deleted_count * 100) / total_unique ))
    else
        local identical_percent=0
        local modified_percent=0
        local added_percent=0
        local deleted_percent=0
    fi

    # Create summary JSON
    cat > "$comp_dir/summary.json" << EOF
{
  "workflow_id": "$WORKFLOW_ID",
  "comparison": "${source_name}_vs_${target_name}",
  "source": {
    "name": "$source_name",
    "file": "$source",
    "total_files": $source_count
  },
  "target": {
    "name": "$target_name",
    "file": "$target",
    "total_files": $target_count
  },
  "results": {
    "identical": {
      "count": $identical_count,
      "percent": $identical_percent
    },
    "modified": {
      "count": $modified_count,
      "percent": $modified_percent
    },
    "added": {
      "count": $added_count,
      "percent": $added_percent
    },
    "deleted": {
      "count": $deleted_count,
      "percent": $deleted_percent
    }
  },
  "timestamp": "$(date -u +"%Y-%m-%dT%H:%M:%SZ")"
}
EOF

    # Clean up temporary files
    rm -f "$temp_source" "$temp_target" "${temp_source}.files" "${temp_target}.files" "${temp_source}.common"

    log_info "Completed $source_name vs $target_name: $identical_count identical, $modified_count modified, $added_count added, $deleted_count deleted"

    # Return summary for aggregation
    echo "$comp_dir/summary.json"
}

# Process all comparisons
process_comparisons() {
    local pids=()
    local summary_files=()

    update_status "running" 0 "Starting comparisons"

    # Track running jobs
    local running_jobs=0

    for i in "${!TARGET_FILES[@]}"; do
        # Wait if we've reached max parallel jobs
        while [[ $running_jobs -ge $MAX_PARALLEL ]]; do
            # Wait for any job to finish
            wait -n
            ((running_jobs--))
            local completed=$((i - running_jobs))
            update_status "running" "$completed" "${TARGET_NAMES[$i]}"
        done

        # Start comparison in background
        local output_subdir="${OUTPUT_DIR}/${SOURCE_NAME}_vs_${TARGET_NAMES[$i]}"
        (
            summary_file=$(compare_files "$SOURCE_FILE" "$SOURCE_NAME" "${TARGET_FILES[$i]}" "${TARGET_NAMES[$i]}" "$output_subdir")
            echo "$summary_file"
        ) > "$TEMP_DIR/result_$$_$i" &

        pids+=($!)
        ((running_jobs++))

        update_status "running" "$i" "${TARGET_NAMES[$i]}"
    done

    # Wait for all remaining jobs to complete
    for pid in "${pids[@]}"; do
        wait "$pid"
    done

    # Collect summary files
    for i in "${!TARGET_FILES[@]}"; do
        if [[ -f "$TEMP_DIR/result_$$_$i" ]]; then
            summary_file=$(cat "$TEMP_DIR/result_$$_$i")
            if [[ -f "$summary_file" ]]; then
                summary_files+=("$summary_file")
            fi
            rm -f "$TEMP_DIR/result_$$_$i"
        fi
    done

    # Generate overall summary
    generate_overall_summary "${summary_files[@]}"

    update_status "completed" "${#TARGET_FILES[@]}" ""
}

# Generate overall summary
generate_overall_summary() {
    local summary_files=("$@")

    local total_identical=0
    local total_modified=0
    local total_added=0
    local total_deleted=0
    local comparisons_json=""

    for summary_file in "${summary_files[@]}"; do
        if [[ -f "$summary_file" ]]; then
            # Parse JSON using grep and sed (pure bash approach)
            local identical=$(grep '"identical"' -A 2 "$summary_file" | grep '"count"' | sed 's/.*: \([0-9]*\).*/\1/')
            local modified=$(grep '"modified"' -A 2 "$summary_file" | grep '"count"' | sed 's/.*: \([0-9]*\).*/\1/')
            local added=$(grep '"added"' -A 2 "$summary_file" | grep '"count"' | sed 's/.*: \([0-9]*\).*/\1/')
            local deleted=$(grep '"deleted"' -A 2 "$summary_file" | grep '"count"' | sed 's/.*: \([0-9]*\).*/\1/')

            total_identical=$((total_identical + identical))
            total_modified=$((total_modified + modified))
            total_added=$((total_added + added))
            total_deleted=$((total_deleted + deleted))

            # Extract comparison name
            local comp_name=$(grep '"comparison"' "$summary_file" | sed 's/.*: "\(.*\)".*/\1/')

            if [[ -n "$comparisons_json" ]]; then
                comparisons_json="${comparisons_json},"
            fi

            comparisons_json="${comparisons_json}
    {
      \"name\": \"$comp_name\",
      \"summary_file\": \"$summary_file\",
      \"identical\": $identical,
      \"modified\": $modified,
      \"added\": $added,
      \"deleted\": $deleted
    }"
        fi
    done

    # Calculate duration
    local end_time=$(date +%s)
    local duration=$((end_time - START_TIME))

    # Create overall summary
    cat > "$OUTPUT_DIR/summary.json" << EOF
{
  "workflow_id": "$WORKFLOW_ID",
  "source": "$SOURCE_NAME",
  "total_targets": ${#TARGET_FILES[@]},
  "completed_comparisons": ${#summary_files[@]},
  "overall_statistics": {
    "total_identical": $total_identical,
    "total_modified": $total_modified,
    "total_added": $total_added,
    "total_deleted": $total_deleted
  },
  "comparisons": [$comparisons_json
  ],
  "duration_seconds": $duration,
  "started": "$(date -u -d @$START_TIME +"%Y-%m-%dT%H:%M:%SZ")",
  "completed": "$(date -u +"%Y-%m-%dT%H:%M:%SZ")"
}
EOF

    log_info "Overall summary saved to: $OUTPUT_DIR/summary.json"
}

# Cleanup
cleanup() {
    # Clean up temp files
    rm -f "$TEMP_DIR"/result_$$_*
    rm -f "$TEMP_DIR"/*_sorted_$$*
}

# Main execution
main() {
    # Parse arguments
    parse_arguments "$@"

    # Validate inputs
    validate_inputs

    # Initialize
    initialize

    # Create initial status file
    create_status_file "initializing" 0 ""

    # Process comparisons
    process_comparisons

    # Cleanup
    cleanup

    # Final output
    log_info "✅ Diff check completed successfully"
    log_info "📊 Compared $SOURCE_NAME against ${#TARGET_FILES[@]} targets"
    log_info "⏱️  Duration: $(($(date +%s) - START_TIME)) seconds"
    log_info "📁 Results saved to: $OUTPUT_DIR"

    # Output summary for PHP to capture
    echo "SUCCESS|$WORKFLOW_ID|$OUTPUT_DIR|${#TARGET_FILES[@]}"
}

# Set up trap for cleanup on exit
trap cleanup EXIT

# Run main function
main "$@"