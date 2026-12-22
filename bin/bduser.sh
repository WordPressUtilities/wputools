#!/bin/bash

echo "# BACKDOOR-USER";

###################################
## Initial datas
###################################

_BD_FILE=$(wputools_create_random_file "bduser");

###################################
## Copy file
###################################

cat "${_TOOLSDIR}SecuPress-Backdoor-User/secupress-backdoor-user.php" > "${_CURRENT_DIR}${_BD_FILE}";

if [[ "${1}" != "all-users" ]];then
    # Only load administrators
    bashutilities_sed "s/get_users()/get_users(array('role'=>'administrator'))/g" "${_CURRENT_DIR}${_BD_FILE}";
fi;

# Default menu is login
bashutilities_sed "s/'dash';/'read';/g" "${_CURRENT_DIR}${_BD_FILE}";

###################################
## Detect multisite
###################################

wputools_select_multisite "$@";

###################################
## Information
###################################

wputools_open_link "${_HOME_URL}/${_BD_FILE}" "to use secupress-backdoor-user";
