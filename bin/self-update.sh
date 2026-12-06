#!/bin/bash

echo "# SELF-UPDATE";

. "${_SOURCEDIR}inc/functions.sh";

# Check online status
if [[ "$(wputools_is_online)" == '0' ]];then
    bashutilities_message "Error : You can't self-update when offline" 'error';
    return;
fi;


_CURRENT_DIR="${PWD}/";

# Update WPUTools
cd "${_SOURCEDIR}";
bashutilities_update_repo_to_latest_main "${_SOURCEDIR}";
_WPUTOOLS_LATEST=$(git describe --tags $(git rev-list --tags --max-count=1));

if [[ "${_WPUTOOLS_VERSION}" == "${_WPUTOOLS_LATEST}" ]]; then
    echo "WPUTools was already at the latest version.";
else
    echo "Successful update from WPUTools v ${_WPUTOOLS_VERSION} to WPUTools v ${_WPUTOOLS_LATEST}";
fi;

_WPCLIVERSION_BEFORE=$(_WPCLICOMMAND cli version);
# Update WP CLI
_WPCLI_URL="https://raw.githubusercontent.com/wp-cli/builds/gh-pages/phar/wp-cli.phar";
_WPCLI_HASH_REMOTE=$(curl -fsSL "${_WPCLI_URL}.sha512" | cut -c1-128);
_WPCLI_HASH_LOCAL=$(php -r 'echo @hash_file("sha512", "wp-cli.phar");');

# Download only if changed, then swap atomically after checking the new phar runs
if [[ "${_WPCLI_HASH_REMOTE}" != "${_WPCLI_HASH_LOCAL}" ]]; then
    if curl -fsSL "${_WPCLI_URL}" -o wp-cli.phar.tmp && php wp-cli.phar.tmp --version > /dev/null; then
        chmod +x wp-cli.phar.tmp;
        mv wp-cli.phar.tmp wp-cli.phar;
    else
        rm -f wp-cli.phar.tmp;
        echo "WP-CLI update failed, previous version kept.";
    fi;
fi;
_WPCLIVERSION_AFTER=$(_WPCLICOMMAND cli version);

if [[ "${_WPCLIVERSION_BEFORE}" == "${_WPCLIVERSION_AFTER}" ]]; then
    echo "WP-CLI was already at the latest version.";
else
    echo "Successful update from ${_WPCLIVERSION_BEFORE} to ${_WPCLIVERSION_AFTER}";
fi;


# Prune cache
if [[ -d ~/.wp-cli ]];then
    _WPCLICOMMAND cli cache prune --quiet;
fi;

# Back to the current dir
cd "${_CURRENT_DIR}";

# Mark update control file
touch "${_UPDATE_CONTROL_FILE}";

# Reload autocomplete
. "${_SOURCEDIR}inc/autocomplete.sh";
