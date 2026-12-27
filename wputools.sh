#!/bin/bash

WPUTools(){

local _WPUTOOLS_VERSION='0.183.0';
local _PHP_VERSIONS=(7.0 7.1 7.2 7.3 7.4 8.0 8.1 8.2 8.3 8.4 8.5 8.6 9.0)
local _PHP_VERSIONS_OBSOLETES=(7.0 7.1 7.2 7.3 7.4 8.0 8.1 8.2 8.3)
local _PHP_VERSIONS_ADVANCED=(8.6 9.0)
local _CURRENT_DIR="${PWD}/";
local _IS_QUIET_MODE="1";

if [[ $* != *--quiet* ]];then
local _IS_QUIET_MODE="0";
cat <<EOF

###################################
## WPU Tools v ${_WPUTOOLS_VERSION}
###################################

EOF
fi;

local _SOURCEDIR="$( dirname "${BASH_SOURCE[0]}" )/";
local _WPCLISRC="${_SOURCEDIR}wp-cli.phar";
local _PLUGINSMANUALDIR="${_SOURCEDIR}plugins/";
local _TOOLSDIR="${_SOURCEDIR}tools/";
local _UPDATE_CONTROL_FILE="${_SOURCEDIR}control.txt";
local _UPDATE_CHECK_EVERY_SEC=86400;
local _HOME_URL='';
local _HAS_HTTPS='0';
local _SITE_ID=1;
local _SITE_NAME='';
local _BACKUP_DIR='';
local _PHP_COMMAND='php';
local _WPUTOOLS_CONNECT_TIMEOUT='5';
local _WPUTOOLS_MANUAL_CALL='0';
local _HAS_WPUTOOLS_LOCAL='0';
local _WPUTOOLS_NO_UPDATE='0';
local _WPUTOOLS_DBIMPORT_IGNORE_LOCALOVERRIDES='0';
local _WPUTOOLS_ACF_PRO_LICENSE='LICENSE';
local _WPUTOOLS_LOCAL_LOADED=();
_WPUWOO_ACTION_DIR="${_TOOLSDIR}wpuwooimportexport/";
_WPUTOOLS_PLUGIN_LIST="${_TOOLSDIR}plugins.txt";
_WPUTOOLS_PLUGIN_FAV_LIST="${_TOOLSDIR}plugins-favorites.txt";
_WPUTOOLS_MUPLUGIN_LIST="${_TOOLSDIR}muplugins.txt";

if [[ -f "${_SOURCEDIR}wputools-local.sh" ]];then
    . "${_SOURCEDIR}wputools-local.sh";
fi;
if [[ -f "${_CURRENT_DIR}../wputools-local.sh" ]];then
    . "${_CURRENT_DIR}../wputools-local.sh";
    _HAS_WPUTOOLS_LOCAL='1';
    _WPUTOOLS_LOCAL_LOADED+=("${_CURRENT_DIR}../wputools-local.sh");
fi;
if [[ -f "${_CURRENT_DIR}wputools-local.sh" ]];then
    . "${_CURRENT_DIR}wputools-local.sh";
    _HAS_WPUTOOLS_LOCAL='1';
    _WPUTOOLS_LOCAL_LOADED+=("${_CURRENT_DIR}wputools-local.sh");
fi;

###################################
## Commands log
###################################

# Path is the current dir, not the WordPress root: the root is only resolved later.
# Grepping a site still works, as its root is a prefix of any subfolder.
if [[ -n "${_WPUTOOLS_COMMANDS_LOG}" ]];then
    if [[ ! -f "${_WPUTOOLS_COMMANDS_LOG}" ]];then
        touch "${_WPUTOOLS_COMMANDS_LOG}";
        chmod 600 "${_WPUTOOLS_COMMANDS_LOG}";
    fi;
    printf '"%s","%s","%s"\n' "$(date +%FT%T)" "${_CURRENT_DIR//\"/\"\"}" "${*//\"/\"\"}" >> "${_WPUTOOLS_COMMANDS_LOG}";
fi;

###################################
## PHP Commmand
###################################

# Load default PHP command
local _PHP_POSSIBLE_COMMANDS=("/usr/local/php8.0/bin/php" "/usr/local/php8.1/bin/php" "/usr/local/php8.2/bin/php" "/usr/local/php8.3/bin/php"  "/opt/php/bin/php");
if ! command -v $_PHP_COMMAND &> /dev/null; then
    for _PHP_POSSIBLE_COMMAND in "${_PHP_POSSIBLE_COMMANDS[@]}"; do
        if [[ -f "${_PHP_POSSIBLE_COMMAND}" ]]; then
            _PHP_COMMAND="${_PHP_POSSIBLE_COMMAND}";
        fi
    done
fi

# Check if command exists
if ! command -v $_PHP_COMMAND &> /dev/null; then
    echo "Error: PHP command not found: $_PHP_COMMAND";
    return 0;
fi;

_WPCLICOMMAND(){
    $_PHP_COMMAND -d error_reporting=0 $_WPCLISRC "$@";
}

typeset -fx _WPCLICOMMAND;

###################################
## Last check
###################################

if [[ ! -f "${_SOURCEDIR}/wputools.sh" ]];then
    echo "Error: WPUTools install folder can't be reached.";
    return 0;
fi;

###################################
## Test submodules
###################################

if [[ ! -f "${_TOOLSDIR}BashUtilities/README.md" || ! -f "${_TOOLSDIR}SecuPress-Backdoor-User/readme.txt" || ! -f "${_TOOLSDIR}wpuwooimportexport/README.md" ]]; then
    cd "${_SOURCEDIR}";
    git submodule update --init --recursive;
    cd "${_CURRENT_DIR}";
fi;

###################################
## Dependencies
###################################

. "${_TOOLSDIR}BashUtilities/modules/files.sh";
. "${_TOOLSDIR}BashUtilities/modules/messages.sh";
. "${_TOOLSDIR}BashUtilities/modules/texttransform.sh";
. "${_TOOLSDIR}BashUtilities/modules/values.sh";
. "${_TOOLSDIR}BashUtilities/modules/git.sh";

###################################
## Test WP Cli
###################################

. "${_SOURCEDIR}inc/install-wpcli.sh";

###################################
## Test PHP
###################################

# Thanks to https://stackoverflow.com/a/53231244
_PHP_VERSION=$("${_PHP_COMMAND}" -v | head -n 1 | cut -d " " -f 2 | cut -f1-2 -d".");
_PHP_VERSION_FULL=$("${_PHP_COMMAND}" -v | head -n 1 | cut -d " " -f 2);
_PHP_VERSION_OK='n';
case "${_PHP_VERSIONS[@]}" in  *"${_PHP_VERSION}"*)
    _PHP_VERSION_OK='y';
esac

if [ "${_PHP_VERSION_OK}" != 'y' ]; then
    bashutilities_message "Wrong PHP Version : ${_PHP_VERSION}" 'error';
    return 0;
fi;

case "${_PHP_VERSIONS_OBSOLETES[@]}" in  *"${_PHP_VERSION}"*)
    bashutilities_message "Your PHP Version is obsolete : ${_PHP_VERSION}" 'warning';
esac

case "${_PHP_VERSIONS_ADVANCED[@]}" in  *"${_PHP_VERSION}"*)
    bashutilities_message "Your PHP Version may not be compatible yet with WordPress : ${_PHP_VERSION}" 'warning';
esac

###################################
## Autocomplete
###################################

if [[ "${_WPUTOOLS_NO_UPDATE}" != '1' ]];then
    _WPUTOOLS_NO_UPDATE='0';
fi

. "${_SOURCEDIR}inc/autocomplete.sh";
if [[ "$1" != "self-update" && "$1" != "go" && "${_WPUTOOLS_NO_UPDATE}" != '1' && "${_IS_QUIET_MODE}" == '0' ]];then
    . "${_SOURCEDIR}inc/check-update.sh";
fi;

###################################
## Router before
###################################

case "${1}" in
    "sandbox" | "src" | "self-update" | "importsite" | "help")
        . "${_SOURCEDIR}bin/${1}.sh";
        . "${_SOURCEDIR}inc/stop.sh";
        return 0;
    ;;
esac

###################################
## Going to the WordPress root dir
###################################

local _WORDPRESS_FOUND='n';
local _SCRIPTSTARTDIR="${PWD}/";

for (( c=1; c<=10; c++ )); do
    if [[ -d "wp-content" && -d "wp-includes" ]]; then
        _WORDPRESS_FOUND='y';
        break;
    else
        cd ..;
        _CURRENT_DIR="${PWD}/";
    fi;
done

if [ "${_WORDPRESS_FOUND}" == 'n' ]; then
    cd "${_SCRIPTSTARTDIR}";
    bashutilities_message 'The script could not find a WordPress root dir' 'error';
    . "${_SOURCEDIR}inc/stop.sh";
    return 0;
fi;

# Load functions
. "${_SOURCEDIR}inc/functions.sh";

if [[ -f "${_CURRENT_DIR}../wputools-local.sh" ]];then
    . "${_CURRENT_DIR}../wputools-local.sh";
    _HAS_WPUTOOLS_LOCAL='1';
fi;
if [[ -f "${_CURRENT_DIR}wputools-local.sh" ]];then
    . "${_CURRENT_DIR}wputools-local.sh";
    _HAS_WPUTOOLS_LOCAL='1';
fi;

###################################
## Not sure if WordPress is installed
###################################

case "$1" in
    "wpconfig" | "update-quick")
        . "${_SOURCEDIR}bin/${1}.sh";
        . "${_SOURCEDIR}inc/stop.sh";
        return 0;
    ;;
esac


###################################
## Test writing in dir
###################################

_WPUTESTFILE_RAND=$(bashutilities_rand_string 6);
_WPUTESTFILE_FILE="test-${_WPUTESTFILE_RAND}.txt";
_WPUTESTFILE_PATH="${_CURRENT_DIR}${_WPUTESTFILE_FILE}";
touch "${_WPUTESTFILE_PATH}";
if [[ ! -f "${_WPUTESTFILE_PATH}" ]];then
    bashutilities_message "WPUTools cant create a file at WordPress root. It will cause problems." 'error';
else
    rm "${_WPUTESTFILE_PATH}";
fi;

###################################
## Get cache dir
###################################

local _FOLDER_CHECKSUM=$(bashutilities_get_folder_checksum "${_CURRENT_DIR}");
local _WPUTOOLS_CACHE_DIR="${TMPDIR:-/tmp}/wputools-cache-${_FOLDER_CHECKSUM}";
if [[ ! -d "${_WPUTOOLS_CACHE_DIR}" ]];then
    mkdir -p "${_WPUTOOLS_CACHE_DIR}";
fi;

###################################
## Getting vars
###################################

local wputools_wp_config_path=$(wputools__get_wp_config_path);
_HOME_URL='';
_SITE_NAME='';
_WPUTOOLS_MULTISITE_URLS=();

# Check for cached home_url
local _HOME_URL_CACHE_FILE="${_WPUTOOLS_CACHE_DIR}/home_url.txt"
if [[ -f "${_HOME_URL_CACHE_FILE}" && $(find "${_HOME_URL_CACHE_FILE}" -mmin -5) ]]; then
    _HOME_URL=$(cat "${_HOME_URL_CACHE_FILE}")
fi

# Check for cached site_name
local _SITE_NAME_CACHE_FILE="${_WPUTOOLS_CACHE_DIR}/site_name.txt"
if [[ -f "${_SITE_NAME_CACHE_FILE}" && $(find "${_SITE_NAME_CACHE_FILE}" -mmin -5) ]]; then
    _SITE_NAME=$(cat "${_SITE_NAME_CACHE_FILE}")
fi

# Check for cached multisite URLs
local _MULTISITE_URLS_CACHE_FILE="${_WPUTOOLS_CACHE_DIR}/multisite_urls.txt"
if [[ -f "${_MULTISITE_URLS_CACHE_FILE}" && $(find "${_MULTISITE_URLS_CACHE_FILE}" -mmin -5) ]]; then
    _WPUTOOLS_MULTISITE_URLS=($(cat "${_MULTISITE_URLS_CACHE_FILE}"));
fi

if [[ -f "${wputools_wp_config_path}" ]];then
    if [[ -z "${_HOME_URL}" || "${_HOME_URL}" == '' ]];then
        _HOME_URL=$(_WPCLICOMMAND option get home --quiet --skip-plugins --skip-themes --skip-packages);
        if [[ -n "${_HOME_URL}" ]]; then
            echo "${_HOME_URL}" > "${_HOME_URL_CACHE_FILE}";
        fi;
        if [[ "${_HOME_URL}" == https://* ]]; then
            _HAS_HTTPS='1';
        fi;
    fi;
    if [[ -z "${_SITE_NAME}" || "${_SITE_NAME}" == '' ]];then
        _SITE_NAME=$(_WPCLICOMMAND option get blogname --quiet --skip-plugins --skip-themes --skip-packages);
        if [[ -n "${_SITE_NAME}" ]]; then
            echo "${_SITE_NAME}" > "${_SITE_NAME_CACHE_FILE}";
        fi;
    fi;
    if grep -q "MULTISITE" "${wputools_wp_config_path}"; then
        if [[ ${_WPUTOOLS_MULTISITE_URLS} == "" ]]; then
            local _multisite_urls_raw=$(_WPCLICOMMAND site list --field=domain --skip-plugins --skip-themes --skip-packages);
            if [[ -n "${_multisite_urls_raw}" ]]; then
                _WPUTOOLS_MULTISITE_URLS=(${_multisite_urls_raw});
                echo "${_multisite_urls_raw}" > "${_MULTISITE_URLS_CACHE_FILE}";
            fi;
        fi
    fi;

fi;


###################################
## Router
###################################

case "$1" in
    "import")
        . "${_SOURCEDIR}bin/wpuwoo.sh" "import-csv" "${2}";
    ;;
    "adminer" | "anonymizedb" | "archivelogs" | "backup" | "bduser" | "cleanhack" | "codechecker" | "debugfile" | "detecthack" | "diagnostic" | "infos" | "language" | "login" | "go" | "duplicatemenu" |  "generatemenus" | "clean" | "update" | "cache" | "cachewarm" | "dbexport" | "dbimport" | "multisite-convert" | "multisite-duplicate" | "multisite-user" | "muplugin" | "nginx-convert" | "optimizeimage" | "plugin" | "quickinstall" | "resizebigimage" | "sample" | "settings" | "search" | "wpuwoo")
        . "${_SOURCEDIR}bin/${1}.sh" "${2}" "${3}" "${4}" "${5}";
    ;;
    "wp")
        _WPCLICOMMAND "${@:2}";
    ;;
    "wpmu")
        if [[ ! -f "${wputools_wp_config_path}" ]] || ! grep -q "MULTISITE" "${wputools_wp_config_path}"; then
            bashutilities_message "This site is not a multisite." 'error';
            return 0;
        fi;
        local _wpmu_url;
        for _wpmu_url in $(_WPCLICOMMAND site list --field=url --skip-plugins --skip-themes --skip-packages); do
            bashutilities_message "${_wpmu_url}";
            _WPCLICOMMAND --url="${_wpmu_url}" "${@:2}";
        done;
    ;;
    "help" | "" | * )
        if [[ "$1" == extension-* ]]; then
            extension_name="${1#extension-}";
            extension_launch="${_SOURCEDIR}extensions/${extension_name}/launch.sh";
            if [[ -f "${extension_launch}" ]]; then
                . "${extension_launch}" "${@:2}";
            else
                bashutilities_message "Extension '${extension_name}' not found." 'error';
                . "${_SOURCEDIR}bin/help.sh";
            fi
        else
            local _WPUTOOLS_SUGGESTION;
            _WPUTOOLS_SUGGESTION=$(wputools_get_command_suggestion "$1");
            if [[ -n "${_WPUTOOLS_SUGGESTION}" ]];then
                bashutilities_message "Unknown command \"${1}\". Did you mean \"${_WPUTOOLS_SUGGESTION}\"?" 'error';
            else
                . "${_SOURCEDIR}bin/help.sh";
            fi;
        fi;
    ;;
esac


. "${_SOURCEDIR}inc/stop.sh";

}

WPUTools "$@";
