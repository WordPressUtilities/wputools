#!/bin/bash

###################################
## TEST URLS
###################################

_wputools_test__file="";
if [[ -f "${_CURRENT_DIR}../wputools-urls.txt" ]];then
    _wputools_test__file="${_CURRENT_DIR}../wputools-urls.txt";
fi;
if [[ -f "${_CURRENT_DIR}wputools-urls.txt" ]];then
    _wputools_test__file="${_CURRENT_DIR}wputools-urls.txt";
fi;

_wputools_test_before_content='';
_wputools_test_after_content='';
_wputools_test_before_length=0;
_wputools_test_after_length=0;

function wputools_call_route(){
    . "${_SOURCEDIR}bin/${1}.sh" "${2}" "${3}" "${4}" "${5}";
}

function wputools_test_check_urls(){
    wputools_call_route cache > /dev/null;
    while read line; do
        if [[ "${line}" != "" ]];then
            echo "";
            echo "####################";
            echo "## Test : ${line}";
            echo "####################";
            echo "";
            wget -qO- --content-on-error "${line}" || echo "## wget error (code $?)";
        fi;
    done < "${_wputools_test__file}"
}

function run_test_after_regenerate(){
    if [[ "${_WPUTOOLS_IGNORE_TESTS_UPDATE}" == '1' ]];then
        return 0;
    fi;
    echo '# RUNNING TESTS : AFTER ACTION';
    local _wputools_test_simple_content=$(wputools_test_check_urls);
    echo "${_wputools_test_simple_content}" > diff-after.txt;
    if [[ -f "/usr/bin/opendiff" ]];then
        opendiff diff-before.txt diff-after.txt;
    fi;
}

function run_test_instant(){
    if [[ "${_WPUTOOLS_IGNORE_TESTS_UPDATE}" == '1' ]];then
        return 0;
    fi;
    if [[ -n "${_wputools_test__file}" && -f "${_wputools_test__file}" ]];then
        echo '# RUNNING TESTS : INSTANT TEST';
        _wputools_test_instant_content=$(wputools_test_check_urls);
        _current_timestamp=$(date +%Y%m%d-%H%M%S)
        echo "${_wputools_test_instant_content}" > "diff-instant-${_current_timestamp}.txt";
    fi;
}

function run_test_before(){
    if [[ "${_WPUTOOLS_IGNORE_TESTS_UPDATE}" == '1' ]];then
        return 0;
    fi;
    if [[ -n "${_wputools_test__file}" && -f "${_wputools_test__file}" ]];then
        echo '# RUNNING TESTS : BEFORE ACTION';
        _wputools_test_before_content=$(wputools_test_check_urls);
        _wputools_test_before_length=${#_wputools_test_before_content};
    fi;
}

function run_test_after(){
    if [[ "${_WPUTOOLS_IGNORE_TESTS_UPDATE}" == '1' ]];then
        return 0;
    fi;
    if [[ -n "${_wputools_test__file}" && -f "${_wputools_test__file}" ]];then
        echo '# RUNNING TESTS : AFTER ACTION';
        _wputools_test_after_content=$(wputools_test_check_urls);
        _wputools_test_after_length=${#_wputools_test_after_content};
        if [[ "${_wputools_test_before_length}" != "${_wputools_test_after_length}" ]];then
            echo "Content size has changed on tested URLs :";
            echo "- Before: ${_wputools_test_before_length}";
            echo "- After: ${_wputools_test_after_length}";
            echo "${_wputools_test_before_content}" > diff-before.txt;
            echo "${_wputools_test_after_content}" > diff-after.txt;
            if [[ -f "/usr/bin/opendiff" ]];then
                opendiff diff-before.txt diff-after.txt;
            fi;
        fi
    fi;
}

function wputools_add_files_to_excludes(){
    local _excluded_git_file="${_CURRENT_DIR}/.git/info/exclude";
    local _excluded_git_file_content=$(cat "${_excluded_git_file}");
    local _excluded_content=$(cat "${_TOOLSDIR}/git-excluded-files.txt");
    local _tmpf=$(mktemp);

    # Load arg
    if [[ "${1}" != '' ]];then
        _excluded_content="${_excluded_content}
${1}";
    fi;
    _excluded_content="${_excluded_git_file_content}
${_excluded_content}";

    # Deduplicate lines in excludes
    echo "${_excluded_content}" > "${_excluded_git_file}";
    sort "${_excluded_git_file}" | uniq > "${_tmpf}";
    mv "${_tmpf}" "${_excluded_git_file}";
}

###################################
## Execute if file exists
###################################

function wputools_execute_file(){
    local _STR_FOUND="“${1}” found. Executing ...";
    local _test_files=( "${1}" "${_CURRENT_DIR}../${1}" "${_SOURCEDIR}${1}" )
    for i in "${_test_files[@]}"; do
        if [[ -f "${i}" ]];then
            echo "${_STR_FOUND}";
            . "${i}" "${2}";
            return 1;
        fi;
    done
}

###################################
## Call URL
###################################

function wputools_call_url(){
    # Manual mode: print the URL and wait, so the caller delays its cleanup
    if [[ "${_WPUTOOLS_MANUAL_CALL}" == '1' ]];then
        echo "Visit this URL then press Enter:";
        echo "${1}";
        read -r;
        return;
    fi;
    curl --connect-timeout "${_WPUTOOLS_CONNECT_TIMEOUT}" -ksL ${_EXTRA_CURL_ARGS} "${1}";
}

###################################
## WPUTools - Getters
###################################

function wputools__get_wp_config_path(){
    local _wpconfigpath="wp-config.php";
    # Same order as wp-load.php
    if [[ ! -f "wp-config.php" && -f "../wp-config.php" && ! -f "../wp-settings.php" ]];then
        _wpconfigpath="../wp-config.php";
    fi;
    echo "${_wpconfigpath}";
}

# Closest command from the help list, if 2 edits or less
function wputools_get_command_suggestion(){
    if [[ -z "${1}" ]];then
        return 0;
    fi;
    grep -o '^wputools [a-z0-9-]*' "${_SOURCEDIR}bin/help.sh" | cut -d ' ' -f 2 | $_PHP_COMMAND -r '$best = ""; $min = 3; foreach (file("php://stdin", FILE_IGNORE_NEW_LINES) as $cmd) { $d = levenshtein($argv[1], $cmd); if ($d < $min) { $min = $d; $best = $cmd; } } echo $best;' "${1}";
}

function wputools__get_db_prefix(){
    local _TMP_DB_PREFIX;
    _TMP_DB_PREFIX=$(bashutilities_search_extract_file "\$table_prefix" "';" "$(wputools__get_wp_config_path)" );
    _TMP_DB_PREFIX=${_TMP_DB_PREFIX/\'/};
    _TMP_DB_PREFIX=${_TMP_DB_PREFIX/=/};
    echo "${_TMP_DB_PREFIX/ /}";
}

function wputools__get_db_user(){
    bashutilities_search_extract_file__php_constant "DB_USER" "$(wputools__get_wp_config_path)";
}

function wputools__get_db_password(){
    bashutilities_search_extract_file__php_constant "DB_PASSWORD" "$(wputools__get_wp_config_path)";
}

function wputools__get_db_host(){
    bashutilities_search_extract_file__php_constant "DB_HOST" "$(wputools__get_wp_config_path)";
}

function wputools__get_db_name(){
    bashutilities_search_extract_file__php_constant "DB_NAME" "$(wputools__get_wp_config_path)";
}

###################################
## WPUTools - Query
###################################

function wputools_query(){
    local _mysql_command="mysql";
    if command -v mariadb >/dev/null 2>&1; then
        alias _mysql_command="mariadb"
    fi

    # Create temp my.cnf
    local rand_cnf=$(bashutilities_rand_string 6);
    local cnf_file="my-${rand_cnf}-";
    local cnf_file_content=$(cat <<EOF
    [client]
user=$(wputools__get_db_user)
password=$(wputools__get_db_password)
host="$(wputools__get_db_host)"
EOF
);
    echo "${cnf_file_content}" > "${cnf_file}";

    # Do query
    case "${1}" in
        "select")
            ${_mysql_command} --defaults-extra-file="${cnf_file}" --skip-column-names -se "${2}";
        ;;
    esac

    # Remove temp my.cnf
    rm "${cnf_file}";
}

###################################
## WPUTools - Query Select
###################################

function wputools_query_select(){
    wputools_query "select" "USE $(wputools__get_db_name);${1}";
}

###################################
## WPUTools - Option
###################################

function wputools_get_real_option(){
    wputools_query_select "SELECT option_value FROM $(wputools__get_db_prefix)options WHERE option_name='${1}' LIMIT 0,1";
}

###################################
## WPUTools get old URL
###################################

function wputools_get_siteurl(){
    wputools_get_real_option 'siteurl';
}

###################################
## Actions on backup dir
###################################

function wputools_backup_uploads_cleanup(){
    echo '- No cleanup';
}

###################################
## Go with subfolder
###################################

function wputools_go_folder_or_subfolder(){
    local _TMPLINE="... ${1}";
    local _tmp_folder="${_CURRENT_DIR}/wp-content/${1}";
    if [[ "${2}" != '' ]];then
        _tmp_folder="${_tmp_folder}/${2}";
        _TMPLINE="${_TMPLINE}/${2}";
    fi;
    echo "${_TMPLINE}";
    if [[ ! -d "${_tmp_folder}" ]];then
        echo 'This folder does not exists.';
        return 0;
    fi;
    cd "${_tmp_folder}";
}

###################################
## Install plugin
###################################

function wputools_install_plugin_folder(){
    if [[ ! -d "${_PLUGINSMANUALDIR}${1}" ]];then
        echo "The ${1} folder is not available in plugins/";
        return 0;
    fi;
    if [[ -d "${_CURRENT_DIR}wp-content/plugins/${1}" ]];then
        echo "The ${1} plugin is already installed";
    else
        cp -r "${_PLUGINSMANUALDIR}${1}"  "${_CURRENT_DIR}wp-content/plugins/${1}";
    fi;
    _WPCLICOMMAND plugin activate "${1}";
}

###################################
## Copy file
###################################

function wputools_create_random_file(){
    local _RANDFILE_RAND=$(bashutilities_rand_string 6);
    local _RANDFILE_FILE="${1}-${_RANDFILE_RAND}.php";
    local _RANDFILE_PATH="${_CURRENT_DIR}${_RANDFILE_FILE}";
    touch "${_RANDFILE_PATH}";
    chmod 0777 "${_RANDFILE_PATH}";
    echo "${_RANDFILE_FILE}";
}

###################################
## Create a random file with shared bootstrap injected
###################################

# $1 = base name (prefix + source file), e.g. "search" -> ${_TOOLSDIR}search.php
function wputools_create_bootstrapped_file(){
    local _FILE=$(wputools_create_random_file "$1");
    cat "${_TOOLSDIR}_bootstrap.php" > "${_CURRENT_DIR}${_FILE}";
    sed '1,/WPU_BOOTSTRAP_END/d' "${_TOOLSDIR}${1}.php" >> "${_CURRENT_DIR}${_FILE}";
    echo "${_FILE}";
}

###################################
## Echo a message if not quiet mode
###################################

function wputools_echo_message(){
    if [[ "${_IS_QUIET_MODE}" == '1' ]];then
        return 0;
    fi;
    echo "${1}";
}

###################################
## Is online
###################################

function wputools_is_online(){
    if [[ "${_WPUTOOLS_IS_ONLINE}" == '1' ]];then
        echo "1";
        return;
    fi;

    # Successful ping
    if ping -q -c 1 1.1.1.1 &>/dev/null; then
        echo "1";
        return;
    fi

    # Github is reachable
    if curl -Is https://raw.githubusercontent.com/ >/dev/null 2>&1; then
        echo "1";
        return;
    fi

    echo "0";

}

###################################
## Convert script arguments to URL arguments
###################################

function wputools_convert_args_to_url(){
    local _ARGS="";
    for arg in "$@"; do
        if [[ $arg == --* ]]; then
            _ARGS="${_ARGS}&${arg:2}";
        fi
    done
    _ARGS="${_ARGS#&}";
    echo "${_ARGS}";
}

###################################
## Check if WordPress is installed
###################################

function wputools_is_wp_installed(){
    local wputools_wp_config_path=$(wputools__get_wp_config_path);
    if [[ ! -f "${wputools_wp_config_path}" ]]; then
        bashutilities_message 'wp-config.php file not found' 'error';
        return 0;
    fi

    # WordPress is not configured
    if [[ "${_HOME_URL}" == '' || "${_SITE_NAME}" == '' ]];then
        bashutilities_message "The WordPress install is not ready." 'error';
        return 0;
    fi;
}

###################################
## Check if it is a multisite
###################################

function wputools_is_multisite(){
    _WPCLICOMMAND site list --field=url >/dev/null 2>&1
}

function wputools_find_url_in_multisite(){
    local _wputools_sites=($(wputools_get_multisite_urls));

    # Clean argument
    local _tmp_home_url=$(wputools_format_home_url "${1}");
    local _tmp_url_www=${_tmp_home_url/\/\//\/\/www\.};
    local _tmp_site_www="";

    for site in "${_wputools_sites[@]}"; do
        _tmp_site_www=${site/\/\//\/\/www\.};

        # If the URL matches a website, use it
        if [[
            "${site}" == "${_tmp_home_url}" ||
            "${site}" == "${_tmp_home_url}/" ||
            "${_tmp_site_www}" == "${_tmp_home_url}" ||
            "${site}" == "${_tmp_url_www}" ||
            "${_tmp_site_www}" == "${_tmp_home_url}/" ||
            "${site}" == "${_tmp_url_www}/"
            ]]; then
            echo "$site";
            return;
        fi
    done

}

function wputools_select_multisite(){
    if ! wputools_is_multisite; then
        return;
    fi

    local _wputools_sites=($(wputools_get_multisite_urls));
    if [[ ${#_wputools_sites[@]} -eq 1 ]]; then
        _HOME_URL="${_wputools_sites[0]}";
        return;
    fi

    for arg in "$@"; do

        # If an argument named url exists, use it
        if [[ "$arg" == *-url=* ]]; then
            local _tmp_home_url=$(wputools_find_url_in_multisite "${arg#*-url=}");
            if [[ -n "${_tmp_home_url}" ]]; then
                _HOME_URL="${_tmp_home_url}";
                echo "Site URL set to ${_HOME_URL} from argument.";
                return;
            else
                echo "The URL '${arg#*-url=}' does not match any site in the multisite.";
            fi

        fi

        # If an argument named blog_id exists, use it
        if [[ "$arg" == *-blog_id=* ]]; then
            local _tmp_blog_id="${arg#*-blog_id=}";
            if wputools_is_website_id_valid "$_tmp_blog_id"; then
                _HOME_URL=$(_WPCLICOMMAND site list --fields=blog_id,url --format=csv | awk -F',' -v id="$_tmp_blog_id" '$1==id {print $2}');
                _HOME_URL=$(wputools_format_home_url "${_HOME_URL}");
                echo "Site URL set to ${_HOME_URL} from argument.";
                return;
            else
                echo "The blog_id '$_tmp_blog_id' is not valid.";
            fi
        fi

    done


    # List all sites home URLs
    echo "Multiple sites detected. Please choose one site to continue:"
    select _wputools_site in "${_wputools_sites[@]}"; do
        if [[ -n "$_wputools_site" ]]; then
            _HOME_URL="$_wputools_site"
            break
        else
            echo "Invalid site. Please try again.";
        fi
    done
}

function wputools_get_multisite_urls(){
    if ! wputools_is_multisite; then
        echo "${_HOME_URL}";
        return;
    fi
    _wputools_multisite_urls=$(_WPCLICOMMAND site list --fields=url,archived --format=csv | grep ',0$');
    _wputools_multisite_urls=$(echo "${_wputools_multisite_urls}" | sed 's/,0$//' | tr -d '\r' | tr '\n' ' ');
    echo "${_wputools_multisite_urls}";
}

function wputools_has_browser_available(){
    if [[ ! -f "/usr/bin/open" ]];then
        return 1;
    fi;

    # Check for GUI session
    if [ -n "$DISPLAY" ] || [ -n "$WAYLAND_DISPLAY" ] || [[ "$OSTYPE" == "darwin"* ]]; then
        return 0;
    fi

    return 1;
}

# Display a link and open it in the browser if possible
# $1 : url, $2 : message suffix, $3 : '0' to never open
function wputools_open_link(){
    local _message="Please follow the link below";
    if [[ "${3}" != '0' ]] && wputools_has_browser_available;then
        _message="${_message} or go to the opened browser window";
        /usr/bin/open "${1}";
    fi;
    echo "${_message}${2:+ ${2}} :";
    echo "${1}";
}

function wputools_is_website_id_valid(){
    if ! wputools_is_multisite; then
        return 1;
    fi
    local _wputools_site_ids=($(_WPCLICOMMAND site list --field=blog_id))
    for id in "${_wputools_site_ids[@]}"; do
        if [[ "$id" == "$1" ]]; then
            return 0;
        fi
    done
    return 1;
}

# Default domain from the current folder name (or its parent if generic), sanitized
function wputools_get_default_domain(){
    local _default_domain=$(basename "${PWD}");
    case "${_default_domain}" in
        htdocs|www|public|public_html) _default_domain=$(basename "$(dirname "${PWD}")");;
    esac
    echo "${_default_domain}" | tr 'A-Z' 'a-z' | tr -c 'a-z0-9_\n' '_';
}

function wputools_format_home_url(){
    local _formatted_url="${1%/}";
    if [[ "${_formatted_url}" != http*://* ]]; then
        _formatted_url="http://${_formatted_url}";
    fi
    if [[ "${_HAS_HTTPS}" == '1' && "${_formatted_url}" != https://* ]]; then
        _formatted_url="https:${_formatted_url#http:}";
    fi
    echo "${_formatted_url}";
}

function wputools_test_url_injection(){

    # config
    local TIMEOUT=10

    # colors
    local RED="\033[0;31m"
    local GREEN="\033[0;32m"
    local YELLOW="\033[0;33m"
    local NC="\033[0m"

    # payloads
    declare -a _PAYLOADS=(
        # --- XSS ---
        's=<script>alert(1)</script>'
        's=%3Cscript%3Ealert(1)%3C/script%3E'
        's=<img src=x onerror=alert(1)>'
        's=%3Cimg%20src=x%20onerror=alert(1)%3E'
        's=<svg/onload=alert(1)>'
        's=%3Csvg/onload=alert(1)%3E'
        's=" autofocus onfocus=alert(1) x="'
        's=%22%20onmouseover%3Dalert(1)%20x%3D%22'
        's=<a href=javascript:alert(1)>test</a>'
        's=%3Ca%20href%3Djavascript%3Aalert(1)%3Etest%3C/a%3E'
        's=javascript:alert(1)'
        's=data:text/html,<script>alert(1)</script>'
        's=vbscript:msgbox(1)'
        's=<scr<script>ipt>alert(1)</script>'
        's=%253Cscript%253Ealert(1)%253C/script%253E'
        's=alert%281%29'

        # --- SQLi ---
        's=1 UNION ALL SELECT 1'
        's=1%20UNION%20ALL%20SELECT%201'
        's=1;DROP TABLE users'
        's=1%3BDROP%20TABLE%20users'
        's=1 OR 1=1'
        's=1%20OR%201=1'
        's=1 AND SLEEP(5)'
        's=1%20AND%20SLEEP(5)'

        # --- LFI / traversal ---
        's=../../etc/passwd'
        's=..%2F..%2Fetc%2Fpasswd'
        's=..%252F..%252Fetc%252Fpasswd'
        's=../../boot.ini'
        's=..\\..\\windows\\win.ini'
        's=%2e%2e%2f%2e%2e%2fetc%2fpasswd'
        's=%252e%252e%252f%252e%252e%252fetc%252fpasswd'

        # --- wrappers / stream ---
        's=php://input'
        's=php://filter/convert.base64-encode/resource=index.php'
        's=data://text/plain;base64,PHNjcmlwdD5hbGVydCgxKTwvc2NyaXB0Pg=='
        's=expect://id'
        's=zip://shell.jpg%23payload.php'

        # --- sensitive files ---
        's=/etc/passwd'
        's=/proc/self/environ'
        's=C:\\Windows\\win.ini'

        # --- encoding / obfuscation ---
        's=base64_encode(test)'
        's=base64_decode(dGVzdA==)'
        's=%00'
        's=%2500'

        # --- command injection ---
        '/ASPSamp/AdvWorks/equipment/catalog_type.asp?ProductType=|shell(""c:cmd.exe"")|"'

        # --- should pass --
        's=gateau+chocolat'
        's=hello%20world'
    )

    # header
    printf "%-5s | %-6s | %-80s\n" "CODE" "TYPE" "PAYLOAD"
    printf "%-5s-+-%-6s-+-%-80s\n" "-----" "------" "------"

    # test loop
    local URL;
    local CODE;
    local TYPE;
    for _payload in "${_PAYLOADS[@]}"; do
        URL="${_HOME_URL}?${_payload}"

        CODE=$(curl -m "$TIMEOUT" -o /dev/null -s -w "%{http_code}" "$URL")

        if [[ "$CODE" == "403" ]]; then
            TYPE="${RED}BLOCK${NC}"
        elif [[ "$CODE" == "404" ]]; then
            TYPE="${YELLOW}NOT FOUND${NC}"
        elif [[ "$CODE" == "500" ]]; then
            TYPE="${YELLOW}ERROR${NC}"
        elif [[ "$CODE" =~ ^2|3 ]]; then
            TYPE="${GREEN}PASS${NC}"
        else
            TYPE="${YELLOW}OTHER${NC}"
        fi

        printf "%-5s | %-14b | %-80s\n" "$CODE" "$TYPE" "$_payload"
    done
}

###################################
## WordPress files infos
###################################

function wputools_get_wp_locale(){
    local _wp_lang=$(grep "\$wp_local_package =" wp-includes/version.php | awk -F"'" '{print $2}');
    echo "${_wp_lang:-en_US}";
}

###################################
## Git main branch : main or master
###################################

function wputools_get_main_branch(){
    git rev-parse --verify --quiet main >/dev/null && echo "main" || echo "master";
}
