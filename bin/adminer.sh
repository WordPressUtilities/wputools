#!/bin/bash

echo "# Adminer";

###################################
## Initial datas
###################################

_WPUADM_FILE=$(wputools_create_random_file "adminer")
cat "${_TOOLSDIR}adminer/adminer.php" > "${_CURRENT_DIR}${_WPUADM_FILE}";

###################################
## Information
###################################

# Customize URL
_WPUADM_URL="${_HOME_URL}/${_WPUADM_FILE}?wputools=1";

_WPUADM_DB_NAME=$(wputools__get_db_name);
if [[ -n "${_WPUADM_DB_NAME}" ]];then
    _WPUADM_URL="${_WPUADM_URL}&db=${_WPUADM_DB_NAME}";
fi;
_WPUADM_DB_USER=$(wputools__get_db_user);
if [[ -n "${_WPUADM_DB_USER}" ]];then
    _WPUADM_URL="${_WPUADM_URL}&username=${_WPUADM_DB_USER}";
fi;
_WPUADM_DB_HOST=$(wputools__get_db_host);
if [[ -n "${_WPUADM_DB_HOST}" ]];then
    _WPUADM_URL="${_WPUADM_URL}&server=${_WPUADM_DB_HOST}";
fi;

# Never open automatically over HTTP
_WPUADM_OPEN='1';
if [[ "${_WPUADM_URL}" == http:* ]] && wputools_has_browser_available; then
    bashutilities_message "Adminer is being served over HTTP. Automatic opening is disabled." 'warning';
    _WPUADM_OPEN='0';
fi
wputools_open_link "${_WPUADM_URL}" "to login" "${_WPUADM_OPEN}";

# Display password
_WPUADM_DB_PASS=$(wputools__get_db_password);
if [[ -n "${_WPUADM_DB_PASS}" ]];then
    echo "DB Password: ${_WPUADM_DB_PASS}";
fi;

echo "";
echo "###################################";
echo "## WARNING"
echo "###################################";
echo "Remember to delete the adminer file.";
echo "rm ${_WPUADM_FILE}";
echo "rm adminer-*";
