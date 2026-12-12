#!/bin/bash

wputools_echo_message "# UPDATE";

###################################
## Help
###################################

if [[ "${1}" == 'help' ]];then
    echo "Help :";
    echo "- '' : Update everything.";
    echo "- 'all-plugins' : Update only plugins.";
    echo "- 'all-submodules' : Update only the submodules.";
    echo "- 'myplugin' : Update 'myplugin'.";
    echo "- 'core' : Update only the core.";
    echo "- 'instant-test' : Launch a test on every page without updating.";
    echo "- 'relaunch-test' : Relaunch the test and open diff.";
    echo "- 'help' : Display this help.";
    return;
fi;

###################################
## Checks before launching update
###################################

wputools_has_git_repo='y';
# Check if a git repository exists
if [[ ! -d "${_CURRENT_DIR}.git" ]];then
    wputools_has_git_repo='n';
fi;

# Check if git is locked
if [[ "${wputools_has_git_repo}" == 'y' && -f "${_CURRENT_DIR}.git/index.lock" ]];then
    bashutilities_message "Error : Git repository is locked" 'error';
    return;
fi;

# Check if there are uncommited changes
if [[ "${wputools_has_git_repo}" == 'y' && $(git status --porcelain) ]]; then
    bashutilities_message "Error : There are uncommited changes" 'error';
    return;
fi;

# Fetch remote refs to compare with an up-to-date origin
if [[ "${wputools_has_git_repo}" == 'y' ]] && ! GIT_TERMINAL_PROMPT=0 git fetch -q origin 2> /dev/null; then
    bashutilities_message "Warning : Could not fetch origin, remote refs may be outdated" 'warning';
fi;

# Check if there are unpushed commits
if [[ "${wputools_has_git_repo}" == 'y' && $(git log origin/$(git symbolic-ref --short HEAD)..HEAD) ]]; then
    bashutilities_message "Error : There are unpushed commits" 'error';
    return;
fi;

# Check if the main branch has commits missing from the current branch
if [[ "${wputools_has_git_repo}" == 'y' ]]; then
    for _main_branch in main master; do
        git show-ref -q "refs/remotes/origin/${_main_branch}" || continue;
        [[ "$(git symbolic-ref --short HEAD)" == "${_main_branch}" ]] && break;
        _behind=$(git rev-list --count "HEAD..origin/${_main_branch}");
        if [[ "${_behind}" != '0' ]]; then
            bashutilities_message "Warning : ${_behind} commit(s) on origin/${_main_branch} are not in the current branch" 'warning';
            echo "To fix this, run : git merge origin/${_main_branch} && git push";
            if [[ $(bashutilities_get_yn "Continue anyway ?" 'n') != 'y' ]];then
                return;
            fi;
        fi;
        break;
    done;
fi;

# Check if WP env is not in production
_WP_PROJECT_ENV=$(_WPCLICOMMAND config get WP_ENVIRONMENT_TYPE);
if [[ "${_WP_PROJECT_ENV}" == 'production' || "${_WP_PROJECT_ENV}" == 'prod' ]];then
    bashutilities_message "Error : You can't update in production" 'error';
    return;
fi;

# Check if memory limit is enough
_MEM_LIMIT=$(_WPCLICOMMAND config get WP_MEMORY_LIMIT);
if [[ "${_MEM_LIMIT}" < '256M' ]];then
    bashutilities_message "Error : Memory limit should be at least 256M" 'error';
    return;
fi;

# Check if an update is already in progress
_has_core_updated_lock=$(_WPCLICOMMAND option --quiet get "core_updater.lock" 2> /dev/null);
_has_auto_updated_lock=$(_WPCLICOMMAND option --quiet get "auto_updater.lock" 2> /dev/null);
if [[ "${_has_core_updated_lock}" != "" || "${_has_auto_updated_lock}" != "" ]];then
    bashutilities_message "Error : An update is already in progress" 'error';
    return;
fi;


_WP_DISALLOW_FILE_EDIT=$(_WPCLICOMMAND config has DISALLOW_FILE_EDIT && _WPCLICOMMAND config get DISALLOW_FILE_EDIT);
_WP_DISALLOW_FILE_MODS=$(_WPCLICOMMAND config has DISALLOW_FILE_MODS && _WPCLICOMMAND config get DISALLOW_FILE_MODS);
if [[ "${_WP_DISALLOW_FILE_EDIT}" == '1' || "${_WP_DISALLOW_FILE_MODS}" == '1' ]];then
    bashutilities_message "Error : You can't update when file edits are disabled" 'error';
    if [[ "${_WP_DISALLOW_FILE_EDIT}" == '1' ]];then
        echo "Please disable DISALLOW_FILE_EDIT in the wp-config file.";
    fi;
    if [[ "${_WP_DISALLOW_FILE_MODS}" == '1' ]];then
        echo "Please disable DISALLOW_FILE_MODS in the wp-config file.";
    fi;
    return;
fi;

# Check online status
if [[ "$(wputools_is_online)" == '0' ]];then
    bashutilities_message "Error : You can't update when offline" 'error';
    return;
fi;

###################################
## Avoid tests
###################################

if [[ "$*" == *'--no-tests'* ]];then
    echo "Tests will be ignored during this update.";
    _WPUTOOLS_IGNORE_TESTS_UPDATE=1;
fi;

###################################
## Variables
###################################

_ADMIN_PROTECT_FILE=$(find . -mount -name 'wputh_admin_protect.php');
_ADMIN_PROTECT_FLAG=".disable_wpu_admin_protect";
_ADMIN_PROTECT_FLAG_FILE="${_CURRENT_DIR}${_ADMIN_PROTECT_FLAG}";
_WPUTOOLS_MAINTENANCE_FILE=".maintenance";
_WPUTOOLS_MAINTENANCE_FILE_PATH="${_CURRENT_DIR}${_WPUTOOLS_MAINTENANCE_FILE}";
_DEBUGLOG_FILE=$(find . -mount -name 'debug.log');

# Set target version for the core update
if [[ "${_WPUTOOLS_CORE_UPDATE_TYPE}" == '' ]];then
    _WPUTOOLS_CORE_UPDATE_TYPE='major';
fi;
# Note: use "${*}" (single string) : "${@#pat}" would strip the prefix on each arg separately
_WPUTOOLS_UPDATE_ARGS="${*}";
if [[ "${_WPUTOOLS_UPDATE_ARGS}" == *'--core-update-type='* ]];then
    _WPUTOOLS_CORE_UPDATE_TYPE="${_WPUTOOLS_UPDATE_ARGS#*--core-update-type=}";
    _WPUTOOLS_CORE_UPDATE_TYPE="${_WPUTOOLS_CORE_UPDATE_TYPE%% *}";
fi;
if [[ "${_WPUTOOLS_UPDATE_ARGS}" == *'--core-update-target='* ]];then
    _WPUTOOLS_CORE_UPDATE_TARGET="${_WPUTOOLS_UPDATE_ARGS#*--core-update-target=}";
    _WPUTOOLS_CORE_UPDATE_TARGET="${_WPUTOOLS_CORE_UPDATE_TARGET%% *}";
fi;

wputools_add_files_to_excludes "${_ADMIN_PROTECT_FLAG}";

# Allow a simple launch of the page test
if [[ "${1}" == 'instant-test' ]];then
    run_test_instant;
    return;
fi;

# Allow a relaunch of the page test
if [[ "${1}" == 'relaunch-test' ]];then
    run_test_after_regenerate;
    return;
fi;

###################################
## Check if ACF Pro license is available
###################################

function wputools__check_acf_pro_install(){
    local _license_opt;
    local _license_wpc;
    local _version_info;

    # Check if ACF is installed
    if [[ ! -f "${_CURRENT_DIR}wp-content/plugins/advanced-custom-fields-pro/acf.php" ]];then
        return 0;
    fi;

    # Check if this is a version which does not support the license in constant.
    _version_info=$(_WPCLICOMMAND plugin --debug=false --quiet get advanced-custom-fields-pro --fields=version --format=csv);
    _version_info=$(echo $_version_info | xargs);
    _version_info="${_version_info/Field,Value version,/}";

    local requiredver='5.11.0';
    local currentver="${_version_info}";
    local wpoption_needed;

    # https://unix.stackexchange.com/a/285928
    if [ "$(printf '%s\n' "$requiredver" "$currentver" | sort -V | head -n1)" = "$requiredver" ]; then
        wpoption_needed='0';
    else
        wpoption_needed='1';
    fi

    # Check if the license is defined
    _license_opt=$(_WPCLICOMMAND option --quiet get acf_pro_license 2> /dev/null);
    if [[ "${_license_opt}" != "" ]];then
        return 0;
    fi;
    _license_wpc=$(_WPCLICOMMAND config --quiet get ACF_PRO_LICENSE 2> /dev/null);
    if [[ "${wpoption_needed}" == "0" && "${_license_wpc}" != "" ]];then
        return 0;
    fi;

    # Not defined : pause
    bashutilities_message "You seem to have installed ACF Pro, but no license is defined.";
    if [[ "${wpoption_needed}" == '0' ]];then
        echo "Please add your license in the wp-config file.";
        echo "define('ACF_PRO_LICENSE','${_WPUTOOLS_ACF_PRO_LICENSE}');";
    else
        echo "Please add your license in the admin area.";
    fi;
    echo "If you ignore this, ACF Pro wont be updated.";
    read -p "Press enter to continue or ignore :";


    local _license_opt=$(_WPCLICOMMAND --quiet option get acf_pro_license 2> /dev/null);
    local _license_wpc=$(_WPCLICOMMAND --quiet config get ACF_PRO_LICENSE 2> /dev/null);

    if [[ "${_license_opt}" == "" && "${_license_wpc}" == "" ]];then
        bashutilities_message "ACF Pro wont be updated.";
    else
        bashutilities_message "ACF Pro will be updated." 'success';
    fi;
}

if [[ "$1" == "" ]];then
    wputools__check_acf_pro_install;
fi;

###################################
## Check if Polylang Pro license is available
###################################


function wputools__check_polylang_pro_install(){
    if [[ ! -f "${_CURRENT_DIR}wp-content/plugins/polylang-pro/polylang.php" ]];then
        return 0;
    fi;

    local _license_opt=$(_WPCLICOMMAND option --quiet get polylang_licenses 2> /dev/null);
    if [[ "${_license_opt}" != "" ]];then
        return 0;
    fi;

    bashutilities_message "You seem to have installed Polylang Pro, but no license is defined." "error";
}


if [[ "$1" == "" ]];then
    wputools__check_polylang_pro_install;
fi;


###################################
## Initial checks
###################################

if [ -f "${_DEBUGLOG_FILE}" ]; then
    _DEBUGLOG_FILE_SIZE=$(wc -c "${_DEBUGLOG_FILE}");
fi;

if [[ -f "${_WPUTOOLS_MAINTENANCE_FILE_PATH}" ]];then
    echo "# Warning: maintenance mode was already active, disabling it";
    _WPCLICOMMAND maintenance-mode deactivate;
fi;

run_test_before;

git add -u . && git add .;
git stash;

touch "${_ADMIN_PROTECT_FLAG_FILE}";
if [ -f "${_ADMIN_PROTECT_FILE}" ]; then
    echo "# Disabling Admin Protect";
    mv "${_ADMIN_PROTECT_FILE}" "${_ADMIN_PROTECT_FILE}.txt";
fi;

_WPCLICOMMAND maintenance-mode activate;

function wputools__delete_old_files(){
    local delete_old_files=$(bashutilities_get_yn "- Do you want to delete some unused WordPress files?" 'n');
    if [[ "${delete_old_files}" == 'n' ]];then
        return 0;
    fi;

    local _file;
    local _file_delete;
    local _files="xmlrpc.php wp-links-opml.php wp-comments-post.php wp-trackback.php wp-mail.php wp-signup.php README.md readme.txt readme.html license.txt";

    for _file in $_files; do
        # If file exists
        if [[ -f "${_CURRENT_DIR}${_file}" ]];then
            _file_delete=$(bashutilities_get_yn "- Do you want to delete ${_file}" 'y');
            if [[ "${_file_delete}" == 'y' ]];then
                rm "${_CURRENT_DIR}${_file}";
                echo "Deleted : ${_file}";
                if ! grep -q "/${_file}" "${_CURRENT_DIR}.gitignore"; then
                    echo "/${_file}" >> "${_CURRENT_DIR}.gitignore";
                fi
            fi;
        fi;
    done
}

function commit_without_protect(){
    git reset;
    git add -A;
    # Admin protect
    git reset -- "${_ADMIN_PROTECT_FLAG}";
    if [[ -n "${_ADMIN_PROTECT_FILE}" ]];then
        git restore --staged "${_ADMIN_PROTECT_FILE}";
        git restore --staged "${_ADMIN_PROTECT_FILE}.txt";
    fi;
    git commit --no-verify -m "${1}";
}

function wputools__update_core(){
    echo '# Updating WordPress core';
    local _CURRENT_WORDPRESS=$(_WPCLICOMMAND core version);
    local _LATEST_WORDPRESS=$(_WPCLICOMMAND core check-update --force-check --field=version);
    if [[ "${_LATEST_WORDPRESS}" == *"uccess"* ]]; then
        _LATEST_WORDPRESS="${_CURRENT_WORDPRESS}";
    fi;
    _LATEST_WORDPRESS=$(echo "${_LATEST_WORDPRESS}" | tail -n 1);

    local _skip_core_update=0;
    local _force_target_version=0;

    # Ensure the target version was really released
    if [[ "${_WPUTOOLS_CORE_UPDATE_TARGET}" != "" ]];then
        local _WP_RELEASED_VERSIONS=$(curl -s --connect-timeout "${_WPUTOOLS_CONNECT_TIMEOUT}" 'https://api.wordpress.org/core/stable-check/1.0/');
        # skip the check if the API is unreachable, "core update" will fail loudly anyway
        if [[ "${_WP_RELEASED_VERSIONS}" != "" && "${_WP_RELEASED_VERSIONS}" != *"\"${_WPUTOOLS_CORE_UPDATE_TARGET}\""* ]];then
            bashutilities_message "The target version ${_WPUTOOLS_CORE_UPDATE_TARGET} does not exist : skipping core update." 'error';
            return 1;
        fi;
    fi;

    # Refuse a downgrade
    if [[ "${_WPUTOOLS_CORE_UPDATE_TARGET}" != "" && "${_WPUTOOLS_CORE_UPDATE_TARGET}" != "${_CURRENT_WORDPRESS}" ]];then
        if [[ "$(printf '%s\n' "${_CURRENT_WORDPRESS}" "${_WPUTOOLS_CORE_UPDATE_TARGET}" | sort -V | head -n1)" == "${_WPUTOOLS_CORE_UPDATE_TARGET}" ]];then
            bashutilities_message "The target version ${_WPUTOOLS_CORE_UPDATE_TARGET} is older than the current version ${_CURRENT_WORDPRESS} : skipping core update." 'error';
            return 1;
        fi;
    fi;

    if [[ "${_WPUTOOLS_CORE_UPDATE_TARGET}" != "" && "${_WPUTOOLS_CORE_UPDATE_TARGET}" == "${_CURRENT_WORDPRESS}" ]]; then
        bashutilities_message "WordPress is already on the target version ${_CURRENT_WORDPRESS} : skipping core update.";
        _LATEST_WORDPRESS="${_CURRENT_WORDPRESS}";
        _skip_core_update=1;
    elif [[ "${_WPUTOOLS_CORE_UPDATE_TARGET}" != "" && "${_WPUTOOLS_CORE_UPDATE_TARGET}" != "${_LATEST_WORDPRESS}" ]]; then
        local _use_target_version=$(bashutilities_get_yn "- Do you want to update from ${_CURRENT_WORDPRESS} to ${_WPUTOOLS_CORE_UPDATE_TARGET} instead of going to ${_LATEST_WORDPRESS} ?" 'n');
        if [[ "${_use_target_version}" == 'y' ]];then
            _LATEST_WORDPRESS="${_WPUTOOLS_CORE_UPDATE_TARGET}";
            _force_target_version=1;
        else
            bashutilities_message "Using latest version ${_LATEST_WORDPRESS} instead of target version." 'warning';
        fi;
    fi;


    # A version explicitly targeted by the user is never downgraded to a minor update
    if [[ "${_skip_core_update}" == '0' && "${_force_target_version}" == '0' && "${_WPUTOOLS_CORE_UPDATE_TYPE}" == "major" && "${_LATEST_WORDPRESS}" != "${_CURRENT_WORDPRESS}" ]]; then
        local _CURRENT_MINOR_VERSION=$(echo "${_CURRENT_WORDPRESS}" | cut -d'.' -f1-2);
        local _LATEST_MINOR_VERSION=$(echo "${_LATEST_WORDPRESS}" | cut -d'.' -f1-2);
        if [[ "${_CURRENT_MINOR_VERSION}" != "${_LATEST_MINOR_VERSION}" ]]; then
            bashutilities_message "Warning: It seems like it is a major update (${_CURRENT_WORDPRESS} -> ${_LATEST_WORDPRESS})" 'warning';
            local switch_minor=$(bashutilities_get_yn "- Do you want to switch to a minor update?" 'n');
            if [[ "${switch_minor}" == 'y' ]];then
                _WPUTOOLS_CORE_UPDATE_TYPE='minor';
            fi;
        fi;
    fi;

    if [[ "${_skip_core_update}" == '0' ]];then
        local _core_update_failed=0;
        if [[ "${_force_target_version}" == '1' || "${_WPUTOOLS_CORE_UPDATE_TYPE}" == 'major' ]];then
            _WPCLICOMMAND core update --skip-themes --version="${_LATEST_WORDPRESS}" || _core_update_failed=1;
        else
            _WPCLICOMMAND core update --skip-themes --minor || _core_update_failed=1;
        fi;
        if [[ "${_core_update_failed}" == '1' ]];then
            bashutilities_message "WordPress core update failed : nothing was committed." 'error';
            return 1;
        fi;
        rm -f "${_CURRENT_DIR}"wp-content/languages/themes/twenty*;

        local _NEW_WORDPRESS=$(_WPCLICOMMAND core version);
        local _WP_UPDATE_TEXT="Update WordPress from ${_CURRENT_WORDPRESS} to ${_NEW_WORDPRESS}";
        if [[ "${_CURRENT_WORDPRESS}" == "${_NEW_WORDPRESS}" ]];then
            _WP_UPDATE_TEXT="Update WordPress";
        fi;
        commit_without_protect "${_WP_UPDATE_TEXT}";
    fi;

    echo '# Updating WordPress core translations';
    _WPCLICOMMAND language core update;

    commit_without_protect "Update WordPress core languages";
}

function wputools__update_plugin_from_folder(){
    local _PLUGIN_ID="${1}";
    local _SOURCE_DIR="${_PLUGINSMANUALDIR}${_PLUGIN_ID}";
    local _TARGET_DIR="${_CURRENT_DIR}wp-content/plugins/${_PLUGIN_ID}";

    # No manual source available for this plugin
    if [[ ! -d "${_SOURCE_DIR}" ]];then
        return 0;
    fi;

    # Plugin is handled by git : never overwrite the repository
    if [[ -d "${_TARGET_DIR}/.git" || -f "${_TARGET_DIR}/.git" ]];then
        return 0;
    fi;

    local _SOURCE_FILE=$(grep -lm1 'Plugin Name:' "${_SOURCE_DIR}"/*.php 2>/dev/null | head -n 1);
    local _SOURCE_VERSION='';
    if [[ -n "${_SOURCE_FILE}" ]];then
        _SOURCE_VERSION=$(grep -m1 -oE 'Version:[[:space:]]*[0-9][^[:space:]]*' "${_SOURCE_FILE}" | grep -oE '[0-9][^[:space:]]*');
    fi;
    if [[ "${_SOURCE_VERSION}" == '' ]];then
        bashutilities_message "No readable plugin version found in plugins/${_PLUGIN_ID} : skipping folder update." 'error';
        return 0;
    fi;

    local _INSTALLED_VERSION=$(_WPCLICOMMAND plugin --debug=false --quiet get "${_PLUGIN_ID}" --field=version);

    # Nothing to do unless the folder holds a newer version
    if [[ "${_SOURCE_VERSION}" == "${_INSTALLED_VERSION}" ]];then
        return 0;
    fi;
    if [[ "$(printf '%s\n' "${_INSTALLED_VERSION}" "${_SOURCE_VERSION}" | sort -V | head -n1)" == "${_SOURCE_VERSION}" ]];then
        return 0;
    fi;

    echo "# Update from plugins/ folder (v${_INSTALLED_VERSION} -> v${_SOURCE_VERSION})";
    rm -rf "${_TARGET_DIR}";
    cp -r "${_SOURCE_DIR}" "${_TARGET_DIR}";
}

function wputools__update_plugin() {
    local _PLUGIN_ID="${1}";
    local _MUPLUGIN_DIR_BASE="${_CURRENT_DIR}wp-content/mu-plugins/${_PLUGIN_ID}";
    local _PLUGIN_DIR_BASE="${_CURRENT_DIR}wp-content/plugins/${_PLUGIN_ID}";
    local _PLUGIN_DIR="${_PLUGIN_DIR_BASE}/";
    local _PLUGIN_LANG="${_CURRENT_DIR}wp-content/languages/plugins/${_PLUGIN_ID}*";

    # Plugin is a file or a mu-plugin
    if [[ -f "${_PLUGIN_DIR_BASE}.php" || -f "${_MUPLUGIN_DIR_BASE}.php" ]];then
        bashutilities_message "The plugin \"${_PLUGIN_ID}\" is a file or a mu-plugin" 'error';
        return;
    fi;

    # Check if plugin dir exists
    if [[ ! -d "${_PLUGIN_DIR}" ]];then
        bashutilities_message "The plugin \"${_PLUGIN_ID}\" does not exists" 'error';
    else
        local _PLUGIN_VERSION_OLD=$(_WPCLICOMMAND plugin --debug=false --quiet get "${_PLUGIN_ID}" --field=version);
        # Reset git status
        git reset;
        # Update
        if [[ -d "${_PLUGIN_DIR}.git" || -f "${_PLUGIN_DIR}.git" ]];then
            # If plugin uses git : update from git
            echo '# Update from git';
            bashutilities_update_repo_to_latest_main "${_PLUGIN_DIR}";
        else
            # Update plugin with WP-CLI
            echo '# Update from WP-CLI';

            if [[ "${_PLUGIN_ID}" == 'advanced-custom-fields-pro' ]];then
                local _acf_api_key=$(_WPCLICOMMAND config --debug=false --quiet get ACF_PRO_LICENSE 2> /dev/null);
                if [[ "${_acf_api_key}" == "" ]];then
                    bashutilities_message "ACF Pro license is not defined. Plugin wont be updated." 'error';
                    return;
                fi;
                rm -rf "${_PLUGIN_DIR}";
                _WPCLICOMMAND plugin --debug=false --quiet install "https://connect.advancedcustomfields.com/v2/plugins/download?p=pro&k=${_acf_api_key}";
            else
                _WPCLICOMMAND plugin --debug=false --quiet --include-vcs update "${_PLUGIN_ID}";
            fi;

            _WPCLICOMMAND language plugin --debug=false --quiet update "${_PLUGIN_ID}";
        fi;
        # Fallback : update from the local plugins/ folder if it holds a newer version
        wputools__update_plugin_from_folder "${_PLUGIN_ID}";
        # Commit plugin update
        local _PLUGIN_VERSION=$(_WPCLICOMMAND plugin --debug=false --quiet get "${_PLUGIN_ID}" --field=version);
        local _PLUGIN_TITLE=$(_WPCLICOMMAND plugin --debug=false --quiet get "${_PLUGIN_ID}" --field=title);
        local _PLUGIN_COMMIT_TEXT="Update Plugin ${_PLUGIN_TITLE} from v${_PLUGIN_VERSION_OLD} to v${_PLUGIN_VERSION}";
        if [[ "${_PLUGIN_VERSION_OLD}" == "${_PLUGIN_VERSION}" ]];then
            local _PLUGIN_COMMIT_TEXT="Update Plugin ${_PLUGIN_TITLE}";
        fi;
        if [[ -d "${_PLUGIN_LANG}" ]];then
            git add "${_PLUGIN_LANG}";
        fi;
        commit_without_protect "${_PLUGIN_COMMIT_TEXT}";
    fi;
}

function wputools__update_all_plugins() {
    echo '# Updating WordPress plugins';
    local _plugin_id _plugins _total _index;
    _plugins=$(_WPCLICOMMAND plugin list --field=name --status=active,active-network,inactive);
    _total=$(echo "${_plugins}" | grep -c .);
    _index=0;
    for _plugin_id in ${_plugins}; do
        _index=$((_index + 1));
        echo "## [${_index}/${_total}] ${_plugin_id}";
        wputools__update_plugin "${_plugin_id}";
    done
}

function wputools__update_all_submodules() {
    echo '# Updating submodules';
    local _submodules _total _index _sm_path;
    _submodules=$(git submodule foreach --quiet 'echo "${sm_path}"');
    _total=$(echo "${_submodules}" | grep -c .);
    _index=0;
    for _sm_path in ${_submodules}; do
        _index=$((_index + 1));
        echo "## [${_index}/${_total}] ${_sm_path}";
        bashutilities_update_repo_to_latest_main "${_sm_path}";
    done

    # Update
    commit_without_protect "Update Submodules";

    # Fix sub-sub-modules behavior.
    git submodule update --init --recursive;
}

function wputools__update_all_themes() {
    echo '# Updating WordPress Themes';
    _WPCLICOMMAND theme update --all;
    commit_without_protect "Update Themes";
}

function wputools__update_all_features() {
    echo '# Updating Features';

    local _mu_autoload="${_CURRENT_DIR}wp-content/mu-plugins/wpu_muplugin_autoloader.php";
    if [[ -f "${_mu_autoload}" ]];then
        curl -o "${_mu_autoload}" "https://raw.githubusercontent.com/Darklg/WPUtilities/master/wp-content/mu-plugins/wpu_muplugin_autoloader.php";
    fi;

    commit_without_protect "Update Features";
}

###################################
## Update
###################################

_PLUGIN_ID="";
if [[ "${1}" != --* ]];then
    _PLUGIN_ID="${1}";
fi;

if [[ "${1}" == 'core' ]];then
    wputools__update_core;
elif [[ "${1}" == 'pll-pro' || "${1}" == 'polylang-pro' ]];then
    wputools__check_polylang_pro_install;
elif [[ "${1}" == 'all-plugins' ]];then
    wputools__check_acf_pro_install;
    wputools__check_polylang_pro_install;
    wputools__update_all_plugins;
elif [[ "${1}" == 'all-features' ]];then
    wputools__update_all_features;
elif [[ "${1}" == 'all-submodules' ]];then
    wputools__update_all_submodules;
elif [[ ! -z "${_PLUGIN_ID}" ]];then
    wputools__update_plugin "${_PLUGIN_ID}"
else

    wputools__check_acf_pro_install;
    wputools__check_polylang_pro_install;

    ###################################
    ## CORE
    ###################################

    wputools__update_core;

    ###################################
    ## Plugins
    ###################################

    wputools__update_all_plugins;

    ###################################
    ## Themes
    ###################################

    wputools__update_all_themes;

    ###################################
    ## Features
    ###################################

    wputools__update_all_features;

    ###################################
    ## Submodules
    ###################################

    wputools__update_all_submodules;

    ###################################
    ## Fixes
    ###################################

    wputools__delete_old_files;

    # Disable object cache for redis-cache if updated
    if [[ -f "${_CURRENT_DIR}wp-content/plugins/redis-cache/includes/object-cache.php" && -f "${_CURRENT_DIR}wp-content/object-cache.php" ]];then
        rm "${_CURRENT_DIR}wp-content/object-cache.php";
    fi;

fi;

###################################
## Closing checks
###################################

rm "${_ADMIN_PROTECT_FLAG_FILE}";
if [ -f "${_ADMIN_PROTECT_FILE}.txt" ]; then
    echo "# Re-enabling Admin Protect";
    mv "${_ADMIN_PROTECT_FILE}.txt" "${_ADMIN_PROTECT_FILE}";
fi;

_WPCLICOMMAND maintenance-mode deactivate;
git stash apply;

run_test_after;

echo "# Update is over !";

if [ -f "${_DEBUGLOG_FILE}" ]; then
    _DEBUGLOG_FILE_SIZE_AFTER=$(wc -c "${_DEBUGLOG_FILE}");
    if [ "${_DEBUGLOG_FILE_SIZE}" != "${_DEBUGLOG_FILE_SIZE_AFTER}" ]; then
        bashutilities_message "Debug log seems to have changed since the update. Please look at it ?" 'warning';
        tail -3 "${_DEBUGLOG_FILE}";
    fi;
fi;

# Clear cache
wputools_call_route cache > /dev/null;
_WPUTOOLS_IGNORE_TESTS_UPDATE=0;
