#!/bin/bash

###################################
## Autocomplete commands
###################################

_WPUTOOLS_AUTOCOMPLETE_WPUWOO_ACTION_DIR="${_WPUWOO_ACTION_DIR}";

# Thanks : https://stackoverflow.com/a/5303225
_wputools_complete() {
    local cur prev prev2 dir ext _reply _val _prefix;

    local _base_wp_dir=$(awk -F '/wp-content'  '{print $1}'  <<<  "${PWD}");
    local _base_wp_dir_content="${_base_wp_dir}/wp-content/";
    local _base_wp_dir_plugins="${_base_wp_dir_content}plugins";
    local _list_backup_dir=( "../backups/" "../" "../local-backups/" );
    local _backup_extensions=( ".tar.gz" ".sql" ".sql.gz" );
    local _WPUTOOLS_ROOT_PATH="$( dirname "${BASH_SOURCE[0]}" )/../";
    local _WPCLIPATH="${_WPUTOOLS_ROOT_PATH}wp-cli.phar";

    COMPREPLY=()
    cur=${COMP_WORDS[COMP_CWORD]}
    if [ $COMP_CWORD -ge 1 ]; then
        prev=${COMP_WORDS[COMP_CWORD-1]}
    fi;
    if [ $COMP_CWORD -ge 2 ]; then
        prev2=${COMP_WORDS[COMP_CWORD-2]}
    fi


    if [[ "$cur" == --* ]]; then
        COMP_WORDBREAKS="${COMP_WORDBREAKS//=}"
    fi

    case "$cur" in
        --url=*)
            _prefix="--url="
            _val="${cur#${_prefix}}"
            COMPREPLY=(
                $(compgen -W "$(echo "${_WPUTOOLS_MULTISITE_URLS[*]}" | sort -u)" -- "$_val")
            )
            COMPREPLY=("${COMPREPLY[@]/#/${_prefix}}")
            return 0
            ;;

        --blog_id=*)
            _prefix="--blog_id="
            _val="${cur#${_prefix}}"

            COMPREPLY=(
                $(compgen -W "$(${_WPCLIPATH} site list --field=blog_id 2>/dev/null | sort -u)" -- "$_val")
            )
            COMPREPLY=("${COMPREPLY[@]/#/${_prefix}}")
            return 0
            ;;
    esac


    if [ $COMP_CWORD -eq 1 ]; then
        _reply="";
        # Load extensions
        for dir in "${_WPUTOOLS_ROOT_PATH}extensions"/*/; do
            if [[ -d "$dir" ]]; then
                _reply+="extension-$(basename "$dir") "
            fi
        done
        COMPREPLY=( $(compgen -W "adminer anonymizedb archivelogs backup bduser cache cachewarm clean cleanhack codechecker dbexport dbimport debugfile detecthack diagnostic duplicatemenu generatemenus go importsite infos language login multisite-convert multisite-duplicate multisite-user muplugin nginx-convert optimizeimage plugin quickinstall resizebigimage sample sandbox search settings self-update src update update-quick wp wpconfig wpmu wpuwoo ${_reply}" -- $cur) )
    elif [ $COMP_CWORD -eq 2 ]; then
        case "$prev" in
            "archivelogs")
                COMPREPLY=( $(compgen -W "all" -- $cur) )
            ;;
            "backup")
                COMPREPLY=( $(compgen -W "all clean code" -- $cur) )
            ;;
            "bduser")
                COMPREPLY=( $(compgen -W "admins all-users" -- $cur) )
            ;;
            "cache")
                COMPREPLY=( $(compgen -W "all opcache wprocket w3tc transient fvm object url purge-cli purge-wputools" -- $cur) )
            ;;
            "codechecker")
                COMPREPLY=( $(compgen -W "all current muplugins theme" -- $cur) )
            ;;
            "diagnostic")
                COMPREPLY=( $(compgen -W "code-profiler cli injection memory now view web" -- $cur) )
            ;;
            "go")
                COMPREPLY=( $(compgen -W "current_theme mu-plugins plugins themes uploads" -- $cur) )
            ;;
            "generatemenus")
                COMPREPLY=( $(compgen -W "--force_add --empty_only" -- $cur) )
            ;;
            "infos")
                COMPREPLY=( $(compgen -W "text csv" -- $cur) )
            ;;
            "dbimport")
                COMPREPLY=( $(compgen -W "latest" -- $cur) )
                for dir in "${_list_backup_dir[@]}"; do
                    if [[ -d "${_base_wp_dir}/$dir" ]]; then
                        for ext in "${_backup_extensions[@]}"; do
                            _reply=$(ls -1 "${_base_wp_dir}/$dir" | awk -F'/' '{print "'$dir'"$NF}' | grep "$ext$");
                            COMPREPLY+=( $(compgen -W "${_reply}" -- $cur) );
                        done
                    fi;
                done
            ;;
            "language")
                COMPREPLY=( $(compgen -W "add-string regenerate" -- $cur) )
            ;;
            "multisite-user")
                COMPREPLY=( $(compgen -W "create addto remove" -- $cur) )
            ;;
            "muplugin")
                COMPREPLY=( $(compgen -W "$(cat "${_WPUTOOLS_MUPLUGIN_LIST}" "${_WPUTOOLS_PLUGIN_LIST}" )" -- $cur) )
            ;;
            "optimizeimage")
                _reply=$(ls -1 . 2>/dev/null | grep -E '\.(jpg|jpeg|png|gif|webp)$')
                COMPREPLY=( $(compgen -W "${_reply}" -- $cur) )
            ;;
            "plugin")
                COMPREPLY=( $(compgen -W "$(cat "${_WPUTOOLS_PLUGIN_LIST}" "${_WPUTOOLS_PLUGIN_FAV_LIST}")" -- $cur) )
            ;;
            "sample")
                _reply=$("${_WPCLIPATH}" post-type list --public=1 --fields=name --format=csv 2>/dev/null | tail -n +2);
                COMPREPLY=( $(compgen -W "all comment help user wptest ${_reply}" -- $cur) );
            ;;
            "update")
                COMPREPLY=( $(compgen -W "all-features all-plugins all-submodules core instant-test relaunch-test" -- $cur) )
                if [[ -d "${_base_wp_dir_plugins}" ]];then
                    _reply=$(ls -1 "${_base_wp_dir_plugins}" | awk -F'/' '{print $NF}');
                    COMPREPLY+=( $(compgen -W "${_reply}" -- $cur) );
                fi;
            ;;
            "wp" | "wpmu")
                # Thanks to https://github.com/wp-cli/wp-cli/issues/6012
                _reply=$(echo 'foreach (WP_CLI::get_root_command()->get_subcommands() as $name => $details) { echo $name. " "; }' | "${_WPCLIPATH}" shell);
                COMPREPLY=( $(compgen -W "${_reply}" -- $cur) );
            ;;
            "wpuwoo")
                _reply=$(ls -1 "${_WPUTOOLS_AUTOCOMPLETE_WPUWOO_ACTION_DIR}tasks/"*.php | awk -F'/' '{print $NF}');
                _reply=${_reply//\.php/};
                COMPREPLY=( $(compgen -W "${_reply}" -- $cur) );
            ;;
            *)
            ;;
        esac
    elif [ $COMP_CWORD -eq 3 ]; then
        if [[ "$prev2" == 'wp' || "$prev2" == 'wpmu' ]];then
            # Load all subcommands
            local _tmp_reply='foreach (WP_CLI::get_root_command()->get_subcommands() as $name => $details) {if($name == "';
            _tmp_reply+=$prev;
            _tmp_reply+='") {foreach ($details->get_subcommands() as $subname => $subdetails) { echo $subname. " "; } }} ';
            _reply=$(echo "${_tmp_reply}" | "${_WPCLIPATH}" shell);
            COMPREPLY=( $(compgen -W "${_reply}" -- $cur) );
        fi;

        if [[ "$prev2" == 'wpuwoo' && "$prev" == 'import-csv' ]];then
            COMPREPLY=( $( compgen -o plusdirs  -f -X '!*.csv' -- $cur ) )
        fi;

        if [[ "$prev2" == 'go' ]];then
            # Go to a plugin
            if [[ "$prev" == 'plugins' || "$prev" == 'themes' || "$prev" == 'uploads' || "$prev" == 'mu-plugins' ]];then
                if [[ -d "${_base_wp_dir_content}${prev}" ]];then
                    _reply=$(ls -1d "${_base_wp_dir_content}${prev}"/*/ 2>/dev/null | awk -F'/' '{print $(NF-1)}');
                    COMPREPLY=( $(compgen -W "${_reply}" -- $cur) );
                fi;
            fi;
        fi;

    fi

    # Add a trailing space when there's exactly one completion (compopt is not supported in all bash versions)
    if [ "${#COMPREPLY[@]}" -eq 1 ]; then
        COMPREPLY[0]="${COMPREPLY[0]} "
    fi


    return 0
}

complete -F _wputools_complete -o nospace wputools

