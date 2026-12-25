#!/bin/bash

echo "# Going to ...";

case "$1" in
    "current_theme" | "active_theme" )
        _CURRENT_THEME=$($_PHP_COMMAND $_WPCLISRC option get stylesheet --quiet --skip-plugins --skip-themes --skip-packages);
        _CURRENT_THEME_PATH="${_CURRENT_DIR}/wp-content/themes/${_CURRENT_THEME}";
        echo "... current theme : ${_CURRENT_THEME}";
        if [[ -z "${_CURRENT_THEME}" ]]; then
            echo "No active theme found.";
            return 0;
        fi;
        if [[ ! -d "${_CURRENT_THEME_PATH}" ]]; then
            echo "Theme ${_CURRENT_THEME} not found.";
            wputools_go_folder_or_subfolder "themes" "${2}";
            return 1;
        fi;
        cd "${_CURRENT_THEME_PATH}";
    ;;
    "mu-plugins" | "mu-plugin" | "mu")
        wputools_go_folder_or_subfolder "mu-plugins" "${2}";
    ;;
    "plugins" | "plugin" )
        wputools_go_folder_or_subfolder "plugins" "${2}";
    ;;
    "themes" | "theme" )
        wputools_go_folder_or_subfolder "themes" "${2}";
    ;;
    "uploads" | "upload" )
        wputools_go_folder_or_subfolder "uploads" "${2}";
    ;;
    *)
        # Same list as inc/autocomplete.sh
        _GO_DESTINATIONS="current_theme mu-plugins plugins themes uploads";
        _GO_SUGGESTION=$(printf '%s\n' ${_GO_DESTINATIONS} | bashutilities_get_closest_match "${1}");
        if [[ -n "${_GO_SUGGESTION}" ]];then
            if [[ $(bashutilities_get_yn "Unknown destination \"${1}\". Did you mean \"${_GO_SUGGESTION}\"?" 'y') == 'y' ]];then
                . "${_SOURCEDIR}bin/go.sh" "${_GO_SUGGESTION}" "${2}";
            fi;
        else
            bashutilities_message "Unknown destination \"${1}\". Available: ${_GO_DESTINATIONS}" 'error';
        fi;
        unset _GO_SUGGESTION _GO_DESTINATIONS;
    ;;
esac
