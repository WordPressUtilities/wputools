<?php
/** Adminer - Compact database management
* @link https://www.adminer.org/
* @author Jakub Vrana, https://www.vrana.cz/
* @copyright 2007 Jakub Vrana
* @license https://www.apache.org/licenses/LICENSE-2.0 Apache License, Version 2.0
* @license https://www.gnu.org/licenses/gpl-2.0.html GNU General Public License, version 2 (one or other)
* @version 6.3.4
*/namespace
Adminer;if(isset($_GET["status"]))$_GET["variables"]=$_GET["status"];if(isset($_GET["import"]))$_GET["sql"]=$_GET["import"];const
VERSION="6.3.4";error_reporting(24575);set_error_handler(function($Ad,$Ed){return!!preg_match('~^Undefined (array key|offset|index)~',$Ed);},E_WARNING|E_NOTICE);if(!preg_match('~^(unsafe_raw)?$~',ini_get("filter.default"))||ini_get("filter.default_flags")){foreach(['_GET','_POST','_COOKIE','_SERVER']as$X){$Yn=filter_input_array(constant("INPUT$X"),FILTER_UNSAFE_RAW);if($Yn)$$X=$Yn;}}$_COOKIE=array_filter($_COOKIE,'is_scalar');if(function_exists("mb_internal_encoding"))mb_internal_encoding("8bit");function
connection($h=null){return($h?:Db::$instance);}function
adminer(){return
Adminer::$instance;}function
driver(){return
Driver::$instance;}function
connect(){$lc=adminer()->credentials();$I=Driver::connect($lc[0],$lc[1],$lc[2]);return(is_object($I)?$I:null);}function
idf_unescape($u){if(!preg_match('~^[`\'"[]~',$u))return$u;$Cg=substr($u,-1);return
str_replace($Cg.$Cg,$Cg,substr($u,1,-1));}function
q($R){return
connection()->quote($R);}function
idx($Ea,$x,$l=null){return($Ea&&array_key_exists($x,$Ea)?$Ea[$x]:$l);}function
number($X){return
preg_replace('~[^0-9]+~','',$X);}function
int_type(){return'(tiny|small|medium|big)?int(eger|\d)?';}function
number_type(){return'(^('.int_type().'|decimal|numeric|number|real|(binary_|half_|scaled_)?float\d?|(binary_)?double( precision)?|(small)?money)$)';}function
text_type(){return'char|text'.(JUSH=="sql"?'|enum|set':'');}function
geometry_type(){return'^(geom|(multi)?(point|linestring|polygon))[a-z]*$';}function
is_user_type($V){return
in_array($V,idx(driver()->structuredTypes(),'User types',[]));}function
full_type_sql(array$n){$V=$n["type"];return(is_user_type($V)?idf_escape($V).substr($n["full_type"],strlen($V)):$n["full_type"]);}function
is_searchable(array$n,array$X){if(!isset($n["privileges"]["where"]))return
false;if(preg_match('~NULL$~',$X["op"]))return
true;$V=$n["type"];$ql=$X["val"];$Xa='binary$|bytea|raw|image|bfile|^vector$'.(JUSH=="mssql"?'|^timestamp$':'|^bit').(JUSH=="oracle"?'|^blob|^long|rowid':'');if(preg_match("~$Xa~",$V))return
false;if(JUSH=="pgsql"&&!preg_match('~'.text_type().'~',$V)){$ni="CAST(NULL AS $V)";if(driver()->convertSearch($ni,$X,$n)==$ni){if($X["op"]=="SQL")return
false;static$sl=[];$G="SELECT ".adminer()->selectSearchCondition($ni,$X["op"]?:"IN",$ql);if(!isset($sl[$G]))$sl[$G]=!!connection()->query($G);return$sl[$G];}}if(preg_match(number_type(),$V)){$pi='-?\d+(\.\d+)?';$Hh='';if(preg_match('~IN$~',$X["op"])){$ql=preg_replace('~^\s*\(\s*(.*?)\s*\)\s*$~s','\1',$ql);$Hh="( *, *$pi)*";}elseif($X["op"]=="BETWEEN")$Hh="\\s+AND\\s+$pi";return
preg_match('~^'.$pi.$Hh.'$~i',$ql);}if(preg_match('~^(small)?date|^timestamp~',$V))return
preg_match('~^\d+-\d+-\d+~',$ql);if(preg_match('~^time~',$V))return
preg_match('~^\d+:\d+~',$ql);if(preg_match('~^bool~',$V)||(JUSH=="mssql"&&$V=="bit"))return
preg_match('~^(t|f|true|false|[01])$~i',$ql);return
true;}function
bracket_escape($u,$Qa=false){static$_n=[':'=>':1',']'=>':2','['=>':3','"'=>':4','='=>':5'];return
strtr($u,($Qa?array_flip($_n):$_n));}function
url_escape($R){static$_n=[];if(!$_n){$_n=[' '=>'+'];foreach(str_split("\"'<>#%&+=?".ini_get("arg_separator.input"))as$ob)$_n[$ob]=sprintf('%%%02X',ord($ob));for($s=0;$s<256;$s++){if($s<32||$s>126)$_n[chr($s)]=sprintf('%%%02X',$s);}}return
strtr((string)$R,$_n);}function
min_version($Ao,$Yg="",$h=null){$h=connection($h);$Pl=$h->server_info;if($Yg&&preg_match('~([\d.]+)-MariaDB~',$Pl,$A)){$Pl=$A[1];$Ao=$Yg;}return$Ao&&version_compare($Pl,$Ao)>=0;}function
charset(Db$g){return(min_version("5.5.3",0,$g)?"utf8mb4":"utf8");}function
ini_set($Pi,$Y){return(function_exists('ini_set')?\ini_set($Pi,$Y):false);}function
ini_bool($Qf){$X=ini_get($Qf);return(preg_match('~^(on|true|yes)$~i',$X)||(int)$X);}function
ini_bytes($Qf){$X=ini_get($Qf);switch(strtolower(substr($X,-1))){case'g':$X=(int)$X*1024;case'm':$X=(int)$X*1024;case'k':$X=(int)$X*1024;}return$X;}function
max_input_vars($J,$hj){$ch=(int)ini_get("max_input_vars");return($ch?(int)floor(($ch-$hj)/$J):0);}function
max_input_vars_error(){$Qf="max_input_vars";return
sprintf('Maximum number of allowed fields exceeded. Please increase %s.',"<b>$Qf = ".ini_get($Qf)."</b>");}function
sid(){static$I;if($I===null)$I=(SID&&!($_COOKIE&&ini_bool("session.use_cookies")));return$I;}function
set_password($_o,$N,$W,$E){if(is_string($E)&&!$_COOKIE["adminer_key"]){$rj=session_get_cookie_params();$_COOKIE["adminer_key"]=rand_string();cookie("adminer_key",$_COOKIE["adminer_key"],$rj["lifetime"]);}$_SESSION["pwds"][$_o][$N][$W]=(is_string($E)?[encrypt_string($E,$_COOKIE["adminer_key"])]:$E);}function
get_password(){$I=get_session("pwds");if(is_array($I))$I=($_COOKIE["adminer_key"]?decrypt_string($I[0],$_COOKIE["adminer_key"]):false);return$I;}function
get_val($G,$n=0,$Tb=null){$Tb=connection($Tb);$H=$Tb->query($G);if(!is_object($H))return
false;$J=$H->fetch_row();return($J?$J[$n]:false);}function
get_vals($G,$d=0){$I=[];$H=connection()->query($G);if(is_object($H)){while($J=$H->fetch_row())$I[]=$J[$d];}return$I;}function
get_key_vals($G,$h=null,$Tl=true){$h=connection($h);$I=[];$H=$h->query($G);if(is_object($H)){while($J=$H->fetch_row()){if($Tl)$I[$J[0]]=$J[1];else$I[]=$J[0];}}return$I;}function
get_rows($G,$h=null,$m="<p class='error'>"){$Tb=connection($h);$I=[];$H=$Tb->query($G);if(is_object($H)){while($J=$H->fetch_assoc())$I[]=$J;}elseif(!$H&&!$h&&$m&&(defined('Adminer\PAGE_HEADER')||$m=="-- "))echo$m.adminer()->error()."\n";return$I;}function
unique_array($J,array$w){foreach($w
as$v){if(preg_match("~^(PRIMARY|UNIQUE)$~",$v["type"])&&!$v["partial"]&&!$v["invalid"]){$I=[];foreach($v["columns"]as$x){if(!isset($J[$x]))continue
2;$I[$x]=$J[$x];}return$I;}}}function
where_function($Ge,$d,array$n){if($Ge=="md5")return
driver()->md5($d,$n)?:$d;return(in_array($Ge,driver()->functions)||in_array($Ge,driver()->grouping)?apply_sql_function($Ge,$d):$d);}function
where(array$Z,array$o=[]){$I=[];foreach((array)$Z["where"]as$x=>$X){$x=bracket_escape($x,true);$d=idf_escape($x);$n=idx($o,$x,[]);$de=$n["type"];$dg=$n&&(is_blob($n)||preg_match('~binary~',$de));$I[]=$d.($dg&&!is_utf8($X)?" = ".driver()->quoteBinary($X):(JUSH=="sql"&&$de=="json"?" = CAST(".q($X)." AS JSON)":(JUSH=="pgsql"&&preg_match('~^jsonb?$~',$n["full_type"])?"::jsonb = ".q($X)."::jsonb":(JUSH=="pgsql"&&preg_match('~\.~',$de)?"::text = ".q($X):(JUSH=="sql"&&is_numeric($X)&&preg_match('~\.~',$X)?" LIKE ".q($X):(JUSH=="mssql"&&!preg_match('~datetime|^timestamp$~',$de)?" LIKE ".q(preg_replace('~[_%[]~','[\0]',$X)):" = ".unconvert_field($n,q($X))))))));if(JUSH=="sql"&&preg_match('~char|text~',$de)&&preg_match("~[^ -@]~",$X))$I[]="$d = ".q($X)." COLLATE ".charset(connection())."_bin";}foreach((array)$Z["null"]as$x)$I[]=idf_escape($x)." IS NULL";foreach((array)$Z["col"]as$s=>$Eb){$X=idx($Z["val"],$s);$I[]=where_function(idx($Z["fun"],$s),idf_escape($Eb),idx($o,$Eb,[])).($X!==null?" = ".q($X):" IS NULL");}return
implode(" AND ",$I);}function
where_columns(array$o){$I=[];foreach((array)$_GET["null"]as$x)$I[$x]=true;foreach(array_keys((array)$_GET["where"])as$x)$I[bracket_escape($x,true)]=true;foreach((array)$_GET["col"]as$Eb)$I[$Eb]=true;return
array_intersect_key($I,$o);}function
where_check($X,array$o=[]){parse_str($X,$rb);return
where($rb,$o);}function
where_link($s,$d,$Y,$Mi="="){$Ji=($Y!==null?$Mi:"IS NULL");return"&where[$s][col]=".url_escape($d).($Ji!=first(adminer()->operators())?"&where[$s][op]=".url_escape($Ji):"")."&where[$s][val]=".url_escape($Y);}function
convert_fields(array$e,array$o,array$M=[]){$I="";foreach($e
as$x=>$X){if($M&&!in_array(idf_escape($x),$M))continue;$Fa=convert_field($o[$x]);if($Fa)$I
.=", $Fa AS ".idf_escape($x);}return$I;}function
cookie_path(){return
strtr(preg_replace('~\?.*~','',$_SERVER["REQUEST_URI"]),[";"=>"%3B",","=>"%2C"]);}function
cookie($B,$Y,$Mg=2592000){header("Set-Cookie: $B=".rawurlencode($Y).($Mg?"; expires=".gmdate("D, d M Y H:i:s",time()+$Mg)." GMT":"")."; path=".cookie_path().(HTTPS?"; secure":"").($B=="adminer_import"?"":"; HttpOnly")."; SameSite=lax",false);}function
php_error_text($m){return(ini_bool("html_errors")?html_entity_decode(strip_tags($m)):$m);}function
php_errors($ib){$Dd=[];set_error_handler(function($Ad,$m)use(&$Dd){$Dd[]=preg_replace('~^\w+\([^)]*\)( \[[^]]*])?:\s*~','',php_error_text($m));return
true;},E_WARNING|E_NOTICE);$ib();restore_error_handler();return$Dd;}function
get_url($ho,$cc){$Dd=php_errors(function()use($ho,$cc,&$I,&$gf){$http_response_header=null;$I=file_get_contents($ho,false,$cc);$gf=(function_exists('http_get_last_response_headers')?http_get_last_response_headers():$http_response_header);});return[$I,(preg_match('~^HTTP/[\d.]+ (\d+)~',idx($gf,0,''),$A)?$A[1]:''),(array)$gf,($I===false?implode("\n",$Dd):''),];}function
json_decode_exact($lg){$lg=str_replace(['\\\\','\\"'],['\\u005c','\\u0022'],$lg);$lg=preg_replace('~"(\\\\u0001[^"]*+")|"[^"]*+"(*SKIP)(*FAIL)~','"\\\\u0001$1',$lg);return
json_decode(preg_replace('~"[^"]*+"(*SKIP)(*FAIL)|-?\d[-+.\deE]*+~','"\\\\u0001$0"',$lg));}function
json_scalar($X){return(is_string($X)&&substr($X,0,1)=="\1"?substr($X,1):$X);}function
json_encode_exact($X,$pe=0){$lg=str_replace(['\\\\','\\"'],["\2","\3"],json_encode($X,$pe));$lg=preg_replace('~"\\\\u0001(-?\d[^"\\\\]*)"|(")\\\\u0001(\\\\u0001[^"]*+")|"[^"]*+"(*SKIP)(*FAIL)~','$1$2$3',$lg);return
str_replace(["\2","\3"],['\\\\','\\"'],$lg);}function
get_settings($gc){parse_str($_COOKIE[$gc],$Ul);return$Ul;}function
get_setting($x,$gc="adminer_settings",$l=null){return
idx(get_settings($gc),$x,$l);}function
save_settings(array$Ul,$gc="adminer_settings"){$Y=http_build_query($Ul+get_settings($gc));cookie($gc,$Y);$_COOKIE[$gc]=$Y;}function
restart_session(){if(!ini_bool("session.use_cookies")&&session_status()==PHP_SESSION_NONE)session_start();}function
stop_session($se=false){$ko=ini_bool("session.use_cookies");if(!$ko||$se){session_write_close();if($ko&&ini_set("session.use_cookies",'0')===false)session_start();}}function&get_session($x){return$_SESSION[$x][DRIVER][SERVER][$_GET["username"]];}function
set_session($x,$X){$_SESSION[$x][DRIVER][SERVER][$_GET["username"]]=$X;}function
auth_url($_o,$N,$W,$k=null){$go=remove_from_uri(implode("|",array_keys(SqlDriver::$drivers))."|username|ext|".($k!==null?"db|":"").($_o=='mssql'||$_o=='pgsql'?"":"ns|").session_name());preg_match('~([^?]*)\??(.*)~',$go,$A);return"$A[1]?".(sid()?SID."&":"").($_GET["ext"]?"ext=".url_escape($_GET["ext"])."&":"").($_o!="server"||$N!=""?url_escape($_o)."=".url_escape($N)."&":"")."username=".url_escape($W).($k!=""?"&db=".url_escape($k):"").($A[2]?"&$A[2]":"");}function
is_ajax(){return($_SERVER["HTTP_X_REQUESTED_WITH"]=="XMLHttpRequest");}function
redirect($Ug,$sh=null,$Q=303){if($sh!==null){restart_session();$_SESSION["messages"][preg_replace('~^[^?]*~','',($Ug!==null?$Ug:$_SERVER["REQUEST_URI"]))][]=$sh;}if($Ug!==null){if($Ug=="")$Ug=".";header("Location: $Ug",true,$Q);exit;}}function
query_redirect($G,$Ug,$sh,$Ck=true,$Ld=true,$Wd=false,$mn=""){if($Ld){$P=microtime(true);$Wd=!connection()->query($G);$mn=format_time($P);}$jm=($G?adminer()->messageQuery($G,$mn,$Wd):"");if($Wd){adminer()->error
.=adminer()->error().$jm.script("messagesPrint();")."<br>";return
false;}if($Ck)redirect($Ug,$sh.$jm);return
true;}class
Queries{static$queries=[];static$start=0;}function
remember_query($G){if(!Queries::$start)Queries::$start=microtime(true);Queries::$queries[]=(driver()->delimiter!=';'?$G:(preg_match('~;$~',$G)?"DELIMITER ;;\n$G;\nDELIMITER ":$G).";");}function
queries($G){remember_query($G);return
connection()->query($G);}function
apply_queries($G,array$U,$Fd='Adminer\table'){foreach($U
as$S){if(!queries("$G ".$Fd($S)))return
false;}return
true;}function
queries_redirect($Ug,$sh,$Ck){$rk=implode("\n",Queries::$queries);$mn=format_time(Queries::$start);return
query_redirect($rk,$Ug,$sh,$Ck,false,!$Ck,$mn);}function
format_time($P){return
sprintf('%.3f s',max(0,microtime(true)-$P));}function
relative_uri($go=''){return
preg_replace_callback('~^[^?]*~',function($A){return
str_replace(":","%3A",$A[0]);},preg_replace('~^[^?]*/([^?]*)~','\1',($go?:$_SERVER["REQUEST_URI"])));}function
remove_from_uri($pj=""){return
substr(preg_replace("~(?<=[?&])($pj".(SID?"":"|".session_name()).")=[^&]*&~",'',relative_uri()."&"),0,-1);}function
get_files($B,$_c=false){$fe=$_FILES[$B];if(!$fe)return
null;foreach($fe
as$x=>$X)$fe[$x]=(array)$X;$I=[];foreach($fe["error"]as$x=>$m){if($m)return$m;$p=$fe["name"][$x];$un=$fe["tmp_name"][$x];$ac=file_get_contents($_c&&preg_match('~\.gz$~',$p)?"compress.zlib://$un":$un);if($_c){$P=substr($ac,0,3);if(function_exists("iconv")&&preg_match("~^\xFE\xFF|^\xFF\xFE~",$P))$ac=iconv("utf-16","utf-8",$ac);elseif($P=="\xEF\xBB\xBF")$ac=substr($ac,3);}$I[]=[$p,$ac];}return$I;}function
get_file($x,$_c=false,$Hc=""){$ie=get_files($x,$_c);if(!is_array($ie))return$ie;$I='';foreach($ie
as$fe){$ac=$fe[1];$I
.=$ac;if($Hc)$I
.=(preg_match("($Hc\\s*\$)",$ac)?"":$Hc)."\n\n";}return$I;}function
upload_error($m){$kh=($m==UPLOAD_ERR_INI_SIZE?ini_get("upload_max_filesize"):0);return($m?'Unable to upload a file.'.($kh?" ".sprintf('Maximum allowed file size is %sB.',$kh):""):'File does not exist.');}function
is_utf8($X){return(preg_match('~~u',$X)&&!preg_match('~[\0-\x8\xB\xC\xE-\x1F]~',$X));}function
utf8_length($X){return
strlen(preg_replace('~[\x80-\xBF]~','',$X));}function
format_number($X){preg_match('~^#+([^#0]+)(?:(#+)\1)?(#*0)$~u','#,##0',$A);$Yl=strlen($A[3]);$I=number_format($X,0,".","");$I=preg_replace('~\B(?=(\d{'.(strlen($A[2])?:$Yl).'})*\d{'.$Yl.'}$)~',$A[1],$I);return
strtr($I,preg_split('~~u','0123456789',-1,PREG_SPLIT_NO_EMPTY));}function
format_status(array$T,$x){$X=idx($T,$x,'?');if(!is_numeric($X))return
h($X);if($X<0)return'?';$Aa=($x=="Rows"&&(JUSH=="sqlite"||$T["Engine"]==(JUSH=="pgsql"?"table":"InnoDB")));$X=in_array($x,["Data_length","Index_length","Data_free"])?adminer()->formatSizeValue($X):format_number($X);return($Aa?"~ ":"").$X;}function
friendly_url($X){return
preg_replace('~\W~i','-',$X);}function
table_status1($S,$Xd=false){$I=table_status($S,$Xd);return($I?reset($I):["Name"=>$S]);}function
column_foreign_keys($S){$I=[];foreach(adminer()->foreignKeys($S)as$q){foreach($q["source"]as$X)$I[$X][]=$q;}return$I;}function
fields_from_edit(){$I=[];foreach((array)$_POST["field_keys"]as$x=>$X){if($X!=""){$X=bracket_escape($X);$_POST["function"][$X]=$_POST["field_funs"][$x];$_POST["fields"][$X]=$_POST["field_vals"][$x];}}foreach((array)$_POST["fields"]as$x=>$X){$B=bracket_escape($x,true);$I[$B]=["field"=>$B,"full_type"=>"","type"=>"","privileges"=>["insert"=>1,"update"=>1,"where"=>1,"order"=>1],"null"=>true,"auto_increment"=>($B==driver()->primary),];}return$I;}function
dump_headers($vf,$Lh=false){$I=adminer()->dumpHeaders($vf,$Lh);$jj=$_POST["output"];if($jj!="text"||$I=="tar"){$Pb=($jj!="text"&&$jj!="file"&&preg_match('~^[0-9a-z]+$~',$jj)?".$jj":"");header("Content-Disposition: attachment; filename=".adminer()->dumpFilename($vf).".$I$Pb");}session_write_close();if(!ob_get_level())ob_start(null,4096);ob_flush();flush();return$I;}function
dump_csv(array$J){$Ln=$_POST["format"]=="tsv";foreach($J
as$x=>$X){if(preg_match('~["\n]|^0[^.]|\.\d*0$|'.($Ln?'\t':'[,;]|^$').'~',$X))$J[$x]='"'.str_replace('"','""',$X).'"';}echo
implode(($_POST["format"]=="csv"?",":($Ln?"\t":";")),$J)."\r\n";}function
parse_csv($oc,$Dl){$I=[];preg_match_all('~(?>"[^"]*"|[^"\r\n]+)+~',$oc,$ah);foreach($ah[0]as$J){preg_match_all("~((?>\"[^\"]*\")+|[^$Dl]*)$Dl~",$J.$Dl,$bh);$I[]=$bh[1];}return$I;}function
csv_value($X){return(preg_match('~^".*"$~s',$X)?idf_unescape($X):$X);}function
apply_sql_function($r,$d){return($r?($r=="unixepoch"?"DATETIME($d, '$r')":($r=="count distinct"?"COUNT(DISTINCT ":strtoupper("$r("))."$d)"):$d);}function
get_temp_dir(){return
ini_get("upload_tmp_dir")?:sys_get_temp_dir();}function
file_open_lock($p){if(is_link($p))return;$ze=@fopen($p,"c+");if(!$ze)return;@chmod($p,0660);if(!flock($ze,LOCK_EX)){fclose($ze);return;}return$ze;}function
file_write_unlock($ze,$sc){rewind($ze);fwrite($ze,$sc);ftruncate($ze,strlen($sc));file_unlock($ze);}function
file_unlock($ze){flock($ze,LOCK_UN);fclose($ze);}function
first(array$Ea){return
reset($Ea);}function
password_file($i){$p=get_temp_dir()."/adminer.key";if(!$i&&!file_exists($p))return'';$ze=file_open_lock($p);if(!$ze)return'';$I=stream_get_contents($ze);if(!$I){$I=rand_string();file_write_unlock($ze,$I);}else
file_unlock($ze);return$I;}function
rand_string(){return(function_exists('random_bytes')?bin2hex(random_bytes(16)):md5(uniqid(strval(mt_rand()),true)));}function
select_value($X,$_,array$n,$kn,array$Jj=[]){if(is_array($X)){$I="";if(array_filter($X,'is_array')==array_values($X)){$rg=[];foreach($X
as$so)$rg+=array_fill_keys(array_keys($so),null);foreach(array_keys($rg)as$og)$I
.="<th>".h($og);foreach($X
as$so){$I
.="<tr>";foreach(array_merge($rg,$so)as$to)$I
.="<td>".select_value($to,$_,$n,$kn,$Jj);}}else{foreach($X
as$og=>$so)$I
.="<tr>".($X!=array_values($X)?"<th>".h($og):"")."<td>".select_value($so,$_,$n,$kn,$Jj);}return"<table>$I</table>";}if(!$_)$_=adminer()->selectLink($X,$n);if($_===null){if(is_mail($X))$_="mailto:$X";if(is_url($X))$_=$X;}$X=driver()->value($X,$n);$I=adminer()->editVal($X,$n);if($I!==null){if(!is_utf8($I))$I="\0";elseif($kn!=""&&is_shortable($n))$I=shorten_utf8($I,max(0,+$kn),"",$Jj);else$I=highlight_matches($I,$Jj);}return
adminer()->selectVal($I,$_,$n,$X);}function
is_blob(array$n){return
preg_match('~blob|bytea|raw|file'.(JUSH=="mssql"?'|binary|image':'').'~',$n["type"])&&!in_array($n["type"],idx(driver()->structuredTypes(),'User types',[]));}function
is_identity_always(array$n){return$n["auto_increment"]&&(JUSH=="mssql"||$n["default"]=="GENERATED ALWAYS AS IDENTITY");}function
is_mail($qd){$Ha='[-a-z0-9!#$%&\'*+/=?^_`{|}~]';$ad='[a-z0-9]([-a-z0-9]{0,61}[a-z0-9])';$Ij="$Ha+(\\.$Ha+)*@($ad?\\.)+$ad";return
is_string($qd)&&preg_match("(^$Ij(,\\s*$Ij)*\$)i",$qd);}function
is_url($R){$ad='[a-z0-9]([-a-z0-9]{0,61}[a-z0-9])';return
preg_match("~^((https?):)?//($ad?\\.)+$ad(:\\d+)?(/\\S*)?(\\?\\S*)?(#\\S*)?\$~iD",$R);}function
is_ipv6($na){$Ne='[\da-f]{1,4}';$cg='\d{1,3}(\.\d{1,3}){3}';return
preg_match("~^(($Ne:){7}$Ne|($Ne:){6}$cg|(($Ne:)*$Ne)?::(($Ne:)*($Ne|$cg))?)$~iD",$na);}function
is_shortable(array$n){return!preg_match('~'.number_type().'|date|time|year~',$n["type"]);}function
url_host($qf){return(strpos($qf,":")!==false?"[$qf]":$qf);}function
server_parts(array$Cj){return["scheme"=>(string)$Cj["scheme"],"host"=>(string)$Cj["host"],"port"=>(string)$Cj["port"],"socket"=>(string)$Cj["socket"],"path"=>(string)$Cj["path"],];}function
parse_server($N){if($N=="")return
server_parts([]);if($N[0]==":"&&!is_ipv6($N)){$Rk=substr($N,1);if(preg_match('~^\d+$~D',$Rk))return
server_parts(["port"=>$Rk]);return(preg_match('~^/[-\w.:/]*$~D',$Rk)?server_parts(["socket"=>$Rk]):null);}$ol="";if(preg_match('~^([-+.\w]+)://~',$N,$A)){$ol=strtolower($A[1]);$N=substr($N,strlen($A[0]));}if(preg_match('~^\[(.+)](:(\d+))?(/[-\w./]*)?$~D',$N,$A))return(is_ipv6($A[1])?server_parts(["scheme"=>$ol,"host"=>$A[1],"port"=>$A[3],"path"=>$A[4]]):null);if(is_ipv6($N))return
server_parts(["scheme"=>$ol,"host"=>$N]);if(preg_match('~^(/[-\w./]*)(:(\d+))?$~D',$N,$A))return
server_parts(["scheme"=>$ol,"host"=>$A[1],"port"=>$A[3]]);return(preg_match('~^([-\w.]*)(:(\d+))?(/[-\w./]*)?$~D',$N,$A)?server_parts(["scheme"=>$ol,"host"=>$A[1],"port"=>$A[3],"path"=>$A[4]]):null);}function
count_rows($S,array$Z,$eg,array$Ne){$G=" FROM ".table($S).($Z?" WHERE ".implode(" AND ",$Z):"");return($eg&&(JUSH=="sql"||count($Ne)==1)?"SELECT COUNT(DISTINCT ".implode(", ",$Ne).")$G":"SELECT COUNT(*)".($eg?" FROM (SELECT 1$G GROUP BY ".implode(", ",$Ne).") x":$G));}function
slow_query($G){$am=driver()->slowQuery($G,adminer()->queryTimeout());ob_flush();flush();return@get_key_vals(($am?:$G),null,false);}function
get_token(){$_k=rand_string();return
bin2hex($_k^"$_SESSION[token]").":$_k";}function
verify_token(){list($vn,$_k)=explode(":",$_POST["token"]);$tl=$_SESSION["token"];return
is_string($tl)&&strlen($_k)==strlen($tl)&&bin2hex($_k^$tl)===$vn&&in_array($_SERVER["HTTP_SEC_FETCH_SITE"],["","same-origin"]);}function
compress_alphabet(){return
strtr(implode(range('"','~')),"'\\","!\n");}function
decompress_string($R,$Oc=""){$ya=array_flip(str_split(compress_alphabet()));$y=strlen($R);$wo=($y?13*($y-1)/2-$ya[$R[0]]:0);$Xa="";$Rk=0;$Sk=0;for($s=1;$s<$y;$s+=2){$Rk=($Rk<<13)+$ya[$R[$s]]*93+$ya[$R[$s+1]];$Sk+=13;while($Sk>=8&&$wo>=8){$Sk-=8;$wo-=8;$Xa
.=chr($Rk>>$Sk);$Rk&=(1<<$Sk)-1;}}if($Xa=="")return"";if($Oc!=""&&function_exists('inflate_init'))return
inflate_add(inflate_init(ZLIB_ENCODING_RAW,['dictionary'=>$Oc]),$Xa,ZLIB_FINISH);return($Oc==""&&function_exists('gzinflate')?gzinflate($Xa):inflate($Xa,$Oc));}function
inflate($Xa,$Oc=""){$Jg=[3,4,5,6,7,8,9,10,11,13,15,17,19,23,27,31,35,43,51,59,67,83,99,115,131,163,195,227,258];$Kg=[0,0,0,0,0,0,0,0,1,1,1,1,2,2,2,2,3,3,3,3,4,4,4,4,5,5,5,5,0];$Sc=[1,2,3,4,5,7,9,13,17,25,33,49,65,97,129,193,257,385,513,769,1025,1537,2049,3073,4097,6145,8193,12289,16385,24577];$Uc=[0,0,0,0,1,1,2,2,3,3,4,4,5,5,6,6,7,7,8,8,9,9,10,10,11,11,12,12,13,13];$I=$Oc;$F=0;do{$ke=inflate_bits($Xa,$F,1);$V=inflate_bits($Xa,$F,2);if(!$V){$F=($F+7)&~7;$y=inflate_bits($Xa,$F,16);$F+=16;$I
.=substr($Xa,$F>>3,$y);$F+=$y<<3;}else{if($V==1){$Sg=array_merge(array_fill(0,144,8),array_fill(0,112,9),array_fill(0,24,7),array_fill(0,8,8));$Vc=array_fill(0,30,5);}else{$Rg=inflate_bits($Xa,$F,5)+257;$Tc=inflate_bits($Xa,$F,5)+1;$C=[16,17,18,0,8,7,9,6,10,5,11,4,12,3,13,2,14,1,15];$zh=array_fill(0,19,0);$yh=inflate_bits($Xa,$F,4)+4;for($s=0;$s<$yh;$s++)$zh[$C[$s]]=inflate_bits($Xa,$F,3);$_h=inflate_table($zh);$Lg=[];while(count($Lg)<$Rg+$Tc){$Hm=inflate_symbol($Xa,$F,$_h);if($Hm==16)$Lg=array_merge($Lg,array_fill(0,inflate_bits($Xa,$F,2)+3,end($Lg)));elseif($Hm==17)$Lg=array_merge($Lg,array_fill(0,inflate_bits($Xa,$F,3)+3,0));elseif($Hm==18)$Lg=array_merge($Lg,array_fill(0,inflate_bits($Xa,$F,7)+11,0));else$Lg[]=$Hm;}$Sg=array_slice($Lg,0,$Rg);$Vc=array_slice($Lg,$Rg);}$Tg=inflate_table($Sg);$Xc=inflate_table($Vc);while(($Hm=inflate_symbol($Xa,$F,$Tg))!=256){if($Hm<256)$I
.=chr($Hm);else{$y=$Jg[$Hm-257]+inflate_bits($Xa,$F,$Kg[$Hm-257]);$Wc=inflate_symbol($Xa,$F,$Xc);$xi=strlen($I)-$Sc[$Wc]-inflate_bits($Xa,$F,$Uc[$Wc]);for($s=0;$s<$y;$s++)$I
.=$I[$xi+$s];}}}}while(!$ke);return($Oc==""?$I:substr($I,strlen($Oc)));}function
inflate_bits($Xa,&$F,$ic){$I=0;for($s=0;$s<$ic;$s++){$I+=((ord($Xa[$F>>3])>>($F&7))&1)<<$s;$F++;}return$I;}function
inflate_table(array$Lg){$S=[];$Db=0;for($Ya=1;$Ya<=max($Lg);$Ya++){foreach($Lg
as$Hm=>$y){if($y==$Ya){$S[$Ya][$Db]=$Hm;$Db++;}}$Db<<=1;}return$S;}function
inflate_symbol($Xa,&$F,array$S){$Db=0;$Ya=0;do{$Db=($Db<<1)+inflate_bits($Xa,$F,1);$Ya++;}while(!isset($S[$Ya][$Db]));return$S[$Ya][$Db];}function
script($fm,$zn="\n"){return"<script".nonce().">$fm</script>$zn";}function
script_src($ho,$Dc=false){return"<script src='".h($ho)."'".nonce().($Dc?" defer":"")."></script>\n";}function
nonce(){return' nonce="'.get_nonce().'"';}function
on($Gd,$We,$Ba=null){$Da=[];foreach(array_slice(func_get_args(),2)as$X)$Da[]=json_encode($X,JSON_UNESCAPED_UNICODE);return" data-on$Gd='".str_replace(['&','<',"'"],['&amp;','&lt;','&#039;'],"$We(".implode(", ",$Da).")")."'";}function
input_hidden($B,$Y=""){return"<input type='hidden' name='".h($B)."' value='".h($Y)."'>\n";}function
input_token(){return
input_hidden("token",get_token());}function
target_blank(){return' target="_blank" rel="noreferrer noopener"';}function
h($R){return
str_replace(['&','<','"',"'","\0"],['&amp;','&lt;','&quot;','&#039;','&#0;'],$R);}function
nl_br($R){return
str_replace("\n","<br>",$R);}function
checkbox($B,$Y,$ub,$vg="",$c="",$_b="",$_g=""){$I="<input type='checkbox' name='".h($B)."' value='".h($Y)."'".($ub?" checked":"").($vg==""&&$_b?" class='$_b'":"").($_g?" aria-labelledby='$_g'":"").$c.">";return($vg!=""?"<label".($_b?" class='$_b'":"").">$I".h($vg)."</label>":$I);}function
optionlist($Ri,$_l=null,$lo=false){$I="";foreach($Ri
as$og=>$so){$Ti=[$og=>$so];if(is_array($so)){$I
.='<optgroup label="'.h($og).'">';$Ti=$so;}foreach($Ti
as$x=>$X)$I
.='<option'.($lo||is_string($x)?' value="'.h($x).'"':'').($_l!==null&&($lo||is_string($x)?(string)$x:$X)===$_l?' selected':'').'>'.h($X);if(is_array($so))$I
.='</optgroup>';}return$I;}function
group_system(array$Uh,$nl=false){$I=[];$Im=[];foreach($Uh
as$B){if($nl?driver()->isSystem(DB,$B):driver()->isSystem($B))$Im[]=$B;else$I[]=$B;}if($Im)$I[sprintf('System%s','')]=$Im;return$I;}function
html_select($B,array$Ri,$Y="",$c="",$_g=""){static$vg=0;$yg="";if(!$_g&&substr($Ri[""],0,1)=="("){$vg++;$_g="label-$vg";$yg="<option value='' id='$_g'>".h($Ri[""]);unset($Ri[""]);}return"<select name='".h($B)."'".($_g?" aria-labelledby='$_g'":"")."$c>".$yg.optionlist($Ri,$Y)."</select>";}function
html_radios($B,array$Ri,$Y="",$Dl=""){$I="";foreach($Ri
as$x=>$X)$I
.="<label><input type='radio' name='".h($B)."' value='".h($x)."'".($x==$Y?" checked":"").">".h($X)."</label>$Dl";return$I;}function
confirm($sh=""){return
on('click','confirmClick',$sh?:'Are you sure?');}function
print_fieldset($t,$Ig,$Do=false){echo"<fieldset><legend id='legend-$t'>","<a href='#fieldset-$t' class='toggle'>$Ig</a>","</legend>","<div id='fieldset-$t'".($Do?"":" class='hidden'").">\n";}function
bold($Za,$_b=""){return($Za?" class='active $_b'":($_b?" class='$_b'":""));}function
js_escape($R){return
str_replace("<","\\x3C",addcslashes($R,"\r\n'\\"));}function
js_escape_re($R){return
addcslashes(preg_quote($R,"/"),"\r\n");}function
pagination_href($D){return
remove_from_uri("page|next").($D?"&page=$D".($_GET["next"]!=""?"&next=".url_escape($_GET["next"]):""):"");}function
pagination($D,$pc){return" ".($D==$pc?($D?"<b>".($D+1)."</b>":$D+1):'<a href="'.h(pagination_href($D)).'">'.($D+1)."</a>");}function
hidden_fields(array$kk,array$_f=[],$Zj=''){$I=false;foreach($kk
as$x=>$X){if(!in_array($x,$_f)){if(is_array($X))hidden_fields($X,[],$x);else{$I=true;echo
input_hidden(($Zj?$Zj."[$x]":$x),$X);}}}return$I;}function
hidden_fields_get(){echo(sid()?input_hidden(session_name(),session_id()):''),($_GET["ext"]?input_hidden("ext",$_GET["ext"]):""),(isset($_GET[DRIVER])?input_hidden(DRIVER,SERVER):""),input_hidden("username",$_GET["username"]);}function
on_upload_progress(&$fo){$fo=(ini_bool("session.upload_progress.enabled")&&ini_get("session.upload_progress.name")?rand_string():"");return($fo?on('submit','uploadProgress',ME."upload=$fo",SESSION_NAME."=$fo"):"");}function
file_input($c,$Rk=""){$eh="max_file_uploads";$fh=ini_get($eh);$kh="upload_max_filesize";$lh=ini_bytes($kh);$Vj=ini_bytes("post_max_size");if($Vj&&$Vj<$lh){$kh="post_max_size";$lh=$Vj;}$mh=ini_get($kh);return(ini_bool("file_uploads")?"<input type='file'$c".on('change','fileChange',(int)$fh,sprintf('Increase %s.',"$eh = $fh"),$lh,sprintf('Increase %s.',"$kh = $mh")).">$Rk":'File uploads are disabled.');}function
enum_input($V,$c,array$n,$Y,$td=""){preg_match_all("~".driver()->enumLength."~",$n["length"],$ah);$Zj=($n["type"]=="enum"?"val-":"");$ub=(is_array($Y)?in_array("null",$Y):$Y===null);$I=($n["null"]&&$Zj?"<label><input type='$V'$c value='null'".($ub?" checked":"")."><i>$td</i></label>":"");foreach($ah[0]as$X){$X=stripcslashes(idf_unescape($X));$ub=(is_array($Y)?in_array($Zj.$X,$Y):$Y===$X);$I
.=" <label><input type='$V'$c value='".h($Zj.$X)."'".($ub?' checked':'').'>'.h(adminer()->editVal($X,$n)).'</label>';}return$I;}function
input(array$n,$Y,$r,$Oa=false,$co=false,$_g=""){$B=h(bracket_escape($n["field"]));echo"<td class='function'>";$_d=driver()->enumLength($n);if($_d){$n["type"]="enum";$n["length"]=$_d;}$Ri=($n["type"]=="enum"||$n["type"]=="set");if(is_array($Y)&&!$r&&!$Ri)$r="json";$lg=($r=="json"||preg_match('~^jsonb?$~',$n["full_type"]));if($lg&&$Y!=''&&(JUSH!="pgsql"||$n["type"]!="json")&&(is_array($Y)||!$_POST["save"])){$pe=JSON_PRETTY_PRINT|JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE;$Y=(is_array($Y)?json_encode($Y,$pe):json_encode_exact(json_decode_exact($Y),$pe));}$Qk=($co&&is_identity_always($n));if($Qk&&!$_POST["save"])$r=null;$He=(isset($_GET["select"])||$Qk?["orig"=>'original']:[])+adminer()->editFunctions($n);$c=" name='fields[$B]".($Ri?"[]":"")."'".($Oa?" autofocus":"");$zg=($_g?" aria-labelledby='$_g'":"");if(!$Ri)$c
.=$zg;echo
driver()->unconvertFunction($n)." ";$S=$_GET["edit"]?:$_GET["select"];if($n["type"]=="enum")echo
h($He[""])."<td>".adminer()->editInput($S,$n,$c,$Y);else{$Ye=(in_array($r,$He)||isset($He[$r]));$le=0;foreach($He
as$x=>$X){if($x===""||!$X)break;$le++;}echo(count($He)>1?"<select name='function[$B]'$zg".on('change','functionChange').on_help_value('^SQL$').">".optionlist($He,$r===null||$Ye?$r:"")."</select>":h(reset($He)))."<td".($le&&count($He)>1?on('input','skipOriginal',$le):"").">";$Sf=adminer()->editInput($S,$n,$c,$Y);if($Sf!="")echo$Sf;elseif(preg_match('~bool~',$n["type"]))echo"<input type='hidden'$c value='0'>"."<input type='checkbox'".(preg_match('~^(1|t|true|y|yes|on)$~i',$Y)?" checked":"")."$c value='1'>";elseif($n["type"]=="set")echo
enum_input("checkbox",$c,$n,(is_string($Y)?explode(",",$Y):$Y));elseif(is_blob($n)&&ini_bool("file_uploads"))echo"<input type='file' name='fields-$B'$zg>";elseif($lg)echo"<textarea$c cols='50' rows='12' class='jush-json'>\n".h($Y).'</textarea>';elseif(($in=preg_match('~text|lob|memo~i',$n["type"]))||preg_match("~\n~",$Y)){if($in&&JUSH!="sqlite")$c
.=" cols='50' rows='12'";else{$K=min(12,substr_count($Y,"\n")+1);$c
.=" cols='30' rows='$K'";}echo"<textarea$c>\n".h($Y).'</textarea>';}else{$Qn=driver()->types();$On=$Qn[$n["type"]];$Ea=preg_match('~\[]~',$n["full_type"]);if($Ea)$nh=0;elseif(preg_match('~date|time|year~',$n["type"])){$Yj=($n["length"]==""&&JUSH=="pgsql"?6:$n["length"]);$_e=(preg_match('~time~',$n["type"])&&preg_match('~^[1-9]\d*$~',$Yj)?$Yj+1:0);$nh=($On?$On+$_e:0);}elseif(!preg_match('~int|vector~',$n["type"])&&preg_match('~^(\d+)(,(\d+))?$~',$n["length"],$A))$nh=(preg_match("~binary~",$n["type"])?2:1)*$A[1]+($A[3]?1:0)+($A[2]&&!$n["unsigned"]?1:0);else$nh=($On?$On+($n["unsigned"]?0:1):0);echo"<input".((!$Ye||$r==="")&&preg_match('~^'.int_type().'$~',$n["type"])&&!$Ea?" type='number'":"")." value='".h($Y)."'".($nh?" data-maxlength='$nh'":"").(preg_match('~char|binary~',$n["type"])&&$nh>20?" size='".($nh>99?60:40)."'":"")."$c>";}echo
adminer()->editHint($S,$n,$Y),(count($He)>1?script("fire(qs('select', qsl('td').previousSibling), 'change');",""):"");}}function
process_input(array$n){$u=bracket_escape($n["field"]);$r=idx($_POST["function"],$u);if($r=="orig")return(preg_match('~^CURRENT_TIMESTAMP~i',$n["on_update"])?idf_escape($n["field"]):false);if($r=="NULL")return"NULL";if(is_blob($n)&&ini_bool("file_uploads")){$fe=get_file("fields-$u");if(!is_string($fe))return
false;return(JUSH=="sql"?"_binary".q($fe):driver()->quoteBinary($fe));}$Y=idx($_POST["fields"],$u);if($Y===null){if(!isset($_FILES["fields"]["name"][$u]))return
false;$Y="";}if($n["type"]=="enum"||driver()->enumLength($n)){$Y=idx($Y,0);if($Y=="orig"||!$Y)return
false;if($Y=="null")return"NULL";$Y=substr($Y,4);}if($n["auto_increment"]&&$Y=="")return
null;if($n["type"]=="set")$Y=implode(",",(array)$Y);if($r=="json"){$Y=json_decode($Y);if(!is_array($Y)&&!is_object($Y))return
false;return$Y;}return
adminer()->processInput($n,$Y,$r);}function
jump_input(){$Ag=['select'=>'select','insert'=>'insert','search'=>(support("table")?'Search data in tables':''),'schema'=>'Schema','database'=>'Database',];$I="<span id='jump'><input type='search' form='jump-form' name='filter' value='".h($_GET["filter"])."'"." placeholder='".'Search'."' aria-label='".'Search'."' autocomplete='off' autocapitalize='off'"." role='combobox' aria-expanded='false' aria-autocomplete='list' aria-controls='jump-list'".on('input','jumpInput').on('keydown','jumpKeydown');foreach($Ag
as$x=>$X)$I
.=($X!=""?" data-$x='".h($X)."'":"");return"$I><input type='submit' form='jump-form' value='".'Search'."' class='hidden'></span> ";}function
search_tables($G,$Ji=""){$_GET["where"]=[["op"=>$Ji,"val"=>$G]];$Cl="<ul>\n";foreach(table_status('',true)as$S=>$T){$B=adminer()->tableName($T);if(isset($T["Engine"])&&$B!=""&&(!$_POST["tables"]||in_array($S,$_POST["tables"]))){$H=connection()->query("SELECT".limit("1 FROM ".table($S)," WHERE ".implode(" AND ",adminer()->selectSearchProcess(fields($S),[],$T)),1));if(!$H||$H->fetch_row()){$gk="<a href='".h(ME."select=".url_escape($S)."&where[0][op]=".url_escape($_GET["where"][0]["op"])."&where[0][val]=".url_escape($_GET["where"][0]["val"]))."'>$B</a>";echo"$Cl<li>".($H?$gk:"<p class='error'>$gk: ".adminer()->error())."\n";$Cl="";}}}echo($Cl?"<p class='message'>".'No tables.':"</ul>")."\n";}function
on_help($in,$Xl=0){return
on('mouseover','helpMouseover',$in,$Xl).on('mouseout','helpMouseout');}function
on_help_value($Jk="",$Pk=""){return
on('mouseover','helpValueMouseover',$Jk,$Pk).on('mouseout','helpMouseout');}function
edit_form($S,array$o,$J,$co,$m='',$G='',$mn=''){$Qm=adminer()->tableName(table_status1($S,true));page_header(($co?'Edit':'Insert'),$m,["select"=>[$S,$Qm]],$Qm);adminer()->editRowPrint($S,$o,$J,$co,$G,$mn);if($J===false){echo"<p class='error'>".'No rows.'."\n";return;}echo"<form method='post' enctype='multipart/form-data' id='form'>\n";$od=false;$Ko=($co&&!isset($_GET["select"])?where_columns($o):[]);$dc=(count($Ko)!=count($o));if(!$dc)$Ko=[];if(!$o)echo"<p class='error'>".'You have no privileges to update this table.'."\n";else{echo"<table class='layout nowrap'".on('keydown','editingKeydown').">\n";$Oa=!$_POST;$s=0;foreach($o
as$B=>$n){$vg="label-field-".($s++);echo"<tr".($Ko[$B]?on('change','whereChange'):"")."><th id='$vg'>".adminer()->fieldName($n);$l=idx($_GET["set"],bracket_escape($B));if($l===null){$l=$n["default"];if($n["type"]=="bit"&&preg_match("~^b'([01]*)'\$~",$l,$Lk))$l=$Lk[1];if(JUSH=="sql"&&preg_match('~binary~',$n["type"]))$l=bin2hex($l);}$Y=($J!==null?($n["type"]=="set"&&is_array($J[$B])?implode(",",$J[$B]):(is_bool($J[$B])?+$J[$B]:$J[$B])):(!$co&&$n["auto_increment"]?"":(isset($_GET["select"])?false:$l)));if(!$_POST["save"]&&is_string($Y))$Y=adminer()->editVal($Y,$n);if(($co&&!isset($n["privileges"]["update"]))||$n["generated"])echo"<td class='function'><td>".($J===null&&$n["generated"]&&is_string($Y)?"<code class='sql jush-".JUSH."'>".h($Y)."</code>":select_value($Y,'',$n,null));else{$od=true;$r=($_POST["save"]?idx($_POST["function"],bracket_escape($B),""):($co&&preg_match('~^CURRENT_TIMESTAMP~i',$n["on_update"])?"now":($Y===false?null:($Y!==null?'':'NULL'))));if(!$_POST&&!$co&&$Y==$n["default"]&&($n["default_sql"]||preg_match('~^[\w.]+\(~',$Y)))$r="SQL";if(preg_match("~time~",$n["type"])&&preg_match('~^CURRENT_TIMESTAMP~i',$Y)){$Y="";$r=(in_array("now",adminer()->editFunctions($n))?"now":"current_timestamp");}if(preg_match("~date~",$n["type"])&&preg_match('~^CURRENT_DATE~i',$Y)){$Y="";$r=(in_array("now",adminer()->editFunctions($n))?"now":"current_date");}if($n["type"]=="uuid"&&$Y=="uuid()"){$Y="";$r="uuid";}if($Oa!==false)$Oa=($n["auto_increment"]||$r=="now"||$r=="uuid"?null:true);input($n,$Y,$r,$Oa,$co,$vg);if($Oa)$Oa=false;}}if(driver()->primary!=""&&!fields($S))echo"<tr>"."<th><input name='field_keys[]'".on('input','fieldChange').">"."<td class='function'>".html_select("field_funs[]",adminer()->editFunctions(["null"=>isset($_GET["select"])]))."<td><input name='field_vals[]'>";echo"</table>\n";}echo"<p>\n";if($od){echo"<input type='submit' value='".'Save'."'>\n";if(!isset($_GET["select"])&&$dc){$Pc=($Ko&&($m!=""||adminer()->error!="")?" disabled":"");echo"<input type='submit' name='insert' value='".($co?'Save and continue editing':'Save and insert next')."' title='Ctrl+Shift+Enter'$Pc".($co?on('click','ajaxForm','Saving…'):"").">\n";}}echo($co?"<input type='submit' name='delete' value='".'Delete'."'".confirm().">\n":"");if(isset($_GET["select"]))hidden_fields(["check"=>(array)$_POST["check"],"clone"=>$_POST["clone"],"all"=>$_POST["all"]]);echo
input_hidden("referer",(isset($_POST["referer"])?$_POST["referer"]:$_SERVER["HTTP_REFERER"])),input_hidden("save",1),input_token(),"</form>\n";}function
repeat_pattern($Ij,$y){return
str_repeat("$Ij{0,65535}",$y/65535)."$Ij{0,".($y%65535)."}";}function
shorten_utf8($R,$y=80,$Cm="",array$Jj=[]){if(!preg_match("(^(".repeat_pattern("[\t\r\n -\x{10FFFF}]",$y).")($)?)u",$R,$A))preg_match("(^(".repeat_pattern("[\t\r\n -~]",$y).")($)?)",$R,$A);$y=strlen(isset($A[2])?$A[1]:preg_replace('~\n[^\n]*\z~',"\n",$A[1]));return
highlight_matches($R,$Jj,$y).$Cm.(isset($A[2])?"":"<i>…</i>");}function
highlight_matches($R,array$Jj,$y=null){if($y===null)$y=strlen($R);$I="";$F=0;if($Jj&&@preg_match_all("((?|".implode("|",$Jj)."))su",$R,$ah,PREG_OFFSET_CAPTURE)){foreach($ah[0]as$A){list($in,$P)=$A;if($in!=""&&$P<$y){$vd=min($P+strlen($in),$y);$I
.=h(substr($R,$F,$P-$F))."<mark>".h(substr($R,$P,$vd-$P))."</mark>";$F=$vd;}}}return$I.h(substr($R,$F,$y-$F));}function
icon($tf,$B,$sf,$pn,$c=""){return"<button ".($B?"type='submit' name='$B'":"draggable='true' tabindex='-1'")." title='".h($pn)."' class='icon icon-$tf".($B?"":" jsonly")."'$c><span>$sf</span></button>";}function
copy_icon(){$hc='Copy';return"<a href='' class='jsonly icon-copy' title='$hc'><span>$hc</span></a>";}if(isset($_GET["file"])){if($_SERVER["HTTP_IF_MODIFIED_SINCE"]){header("HTTP/1.1 304 Not Modified");exit;}header("Expires: ".gmdate("D, d M Y H:i:s",time()+365*24*60*60)." GMT");header("Last-Modified: ".gmdate("D, d M Y H:i:s")." GMT");header("Cache-Control: immutable");ini_set("zlib.output_compression",'1');if($_GET["file"]=="default.css"){header("Content-Type: text/css; charset=utf-8");echo
decompress_string(')c,GViDp5/g%ep~AEOy$i:}]J]**rSogx(XrKKR@%:>!T"d:"RBCp5$7~ydI8dK/(w=5Q9eZ>v=cyi?,E<bn?JUn[VW9Q)ljh#JbanVQaGce
%W0rW!T%9S.2b0rVLW_:Swm8Q4kBHdMZ]%;}cz2zlGp*"V&Vg$KSV=loS)WTa*y/)A993@0`.jTvvoJC>^U+;6cPFd`5?"U~);ldC$*f_]t0I?lxT$Y[Gq!2Z9)`wR^sq
_mlz*Y*@`1#n:|Cxp])~-99)WKVe&ON7YNmF_3VbcpwR)bFw2
Ogo>NHoY5dN)
{"Gp*]t;>K>0L(n%^aAfN$/Kk]oJvVrv4j%g=L`Ak1ZJ4[f$XUREe>>hFOe3>ce%Q_>#mR3&sh:(bPpGS[zsk;."J;eBnc}J$fT.u0__^NT:rN+>^&(;}^qHfD9?vbF0^h,/OQ|gG[HjmF&qBEM:8POvU."0UA$rQuFE-hnJX=ka&j7>LI+^L]hL1q+bxgeDY#.J[M@_uomP&@qRS=}b$vxgMKZuZ[r-ki}"h7NQcxf2)J,4p4$
5#$aay"Qg3/Fsg?8!O.cXW"0RY#B!KvVB:y0B>SG))}S#vwlw6wLp<iF,+x/5-1p<DMs%I#
&>~r]#BJ)iPxX0Z%)f6*;_=NBEWhC`*h[.Tj)>#%_x"8w^1aNR2ti"
2j97bx8Klh1X)`NoFX6=O?LS_;cVaiVzo!pLnB<fcB"7aEIV7Q3Oi5g@OoPaQ]s,N3X|[5D[GZ2Z;O<~FtO`H=Wn.X/<[@fPNNAG_hP#%M6s/[/9s?@%NO8]AORbWuywULW-Qk.<]<Q44`efjLO2hY1"6F<m%7,m!U<=?:`dg70IhYm^+BL.yGh/7Pwql&V+5t*
nF)-G4$S!;({
xj-qB=FeU(GHpj0+uk(K-%"!?u{"zg5<VhU?y&f-8UihU6vZ.WRn|PmnBcdN.h9v,/-?IDPwCLH%ovxQV"7);3~<(^ca?VK,RrK=KWmewr#Y
d,(#BtoA
x^ynqX9oI[E/`<8a<.f"h%Qs8@I==uT0!B8GwZ_g3.fCSiuyDvrrvczIH*bki7Jn*hFn6B<fp6bdrZr&XhV4&j&FkF(s:fEXx9(QqP2N/jm[93knCfl6&pGTA`w2/.,;0#^>:Ac!sZYF2j1,l72YBf#P;M!u7dop>R&%E
d+u%!A}fedkW/#%H$&I/KZaI7S~-njMVI7}PrG&U2.U!Z-O#%6Z]b6u?h
L9*G=f;.+."rt!8[gI[D;-xq//rO-^wmqx~=/Jm&PT:lA$}9JO(`u
$e#*+wa
u0-X{:K0_;WO5fnR@I
6D@6JBA3K;6iby(|^ua]dMo@jK)h[NWYp^^e&/1y,njZ2:9nqK/[2k4TWS5Y>i&aP:;JBU8,,,hy7PoQ[EGk)*yv:)?w[Q70WI"-$CO[NU+mf6b2BR#(h^/0c72IZ3wgiC.V&5/--!jc7_BN&jb9Kd;{"m0e4XO1OO?$?Inv9f"oN"ARB[wVp`
Uk?%>a1VUap4U<M(WuB/6d_fNL(2_EVNp?@lR;+51q7gadeQ,r?XcmqZT<`,Nr.f[uz$YlR%~HB8OYc?-*YQc<:!9]P:o.5rU&:YN1SIw/A63`1=}hQWXgK?;%Drq]3*%XTs?*3>Mp{q;UqbF9?b
GvF;hi6/U=+f_xjh
1-?#Nm/$-E*TQh8C.NI.K=7@j#v:~XFNw,WyNfF(4kGsTNZ5LZaVu3Y+@Ofp`WIET8#/}CP$Sh6!B5s%8I;m|XqkZW]G6e1v:o|xiFlTwXeO8f1Pd<R9nwhEWs*gfZfc:Km#?*U1=H*VGTy(`)97leA=.#H=X&|oRaABCB34E]v#B/|kIY(5{ERo4Hgx(&V?d(6Hn8!lD!U@E
{[ZB&OlN^[mOA1ts0g)WSY;@tYH<8ICaY<HfaqtGzH"C]!HNI&w350b8:Emvv[RWY?5,NK$p|
{8m;AFKZxgAu36y$`5q$C4A.*M0lA"Np(%WRUD02IlAbH83*(fn&fpW-V@CO!)6[(Ixqz9GMkVF([5D>O3e>lPs_BC0QNo]%o.&i*5Vd}-Lox^gXc&@t<m$$jr5_(E9>(.d,CqY_^XQD9YF3.szutTUySPX;|%*&0D~y0k6igmX;#
5V~.CJ)K0?m!!.x&qt4,qetI$5#]
RbcDJR7?[zauG~=A<g-C6["*<wKn!IRxEuUNxE=q=9EZw3_W>y6Q;~Dn-lXNdXn)IW(YY8(O9Ob%@ytY6@T>uL"B
QW*XQL<A?[@T)":5YOeSH5JC"d=Sc22dcI3Nf+_!1Hn:|QPIjpfk#&60@o,8H)J9L5]4kQ5
r9oT5QRFqU&mLUyF]x(Bk/WS)P}W?O:70YB0cVN03<I5YmsTgE?>MU(Uw1"-k/$_IjGnZEA!U*HNgJ!mrr6,)U&C?XXAj!sN*n[_*xI/_BZn+nb3#W4r/lv1&ZkqA.5+xJAJmnd>ayfR$N{[kZ;,3XPsL`6SZ2vRqgRHw&(/~f-7`@Zq6#}!.gyZ1a%]&J9#b-)93Cd;f3pq
]<_Ij`r#,xlm2N*TYqdJ`5P~1$EP@%(AlTTrvD`M?Te=]KA1Pr?J5W2_kOL6._e7@n``f=Jhm]6E4{_GUN^v?wR%l,?4_Ac7,6kH9=e8-]/.&]grkpJ{E)hPm`qRsNaZK"mpFBV-4lS^)4W7x!8htQ#Q_-!Z=?KT:0X{X,m}=lHWdgSVR!Ly3b9EFZbI:PilQ~Q#mlFlZ4EU[(B/XG>iloFEL)s]k!;[6dB7D^6;]XT&?h_,%LD:Phu`mgPzY1JcYhArv*fb]Sr:VWd8[|a%&-0P4K2vK40+_/,wd+F3HEkosKyU"&P/^SqvIz%<6Uf*3
]tHqD[J!%sm}o"+-KdGXV?ukas2,
`*:6,(p)XuS&9@P(KPb`zT294`.m-H:U2K%cmLCO=,}k+;#PPZjxgGC7PtEeA>E%hXSS5fsbG>,_ue]&?5h)DjDh5X6C@bo3~)t+VXWQDz$rMIty+I4Kt
krnn]]&y(q,nkW;G@lsxI,jkL@6nC7_^Aq~R,vMlWxa`{B}W;c4%1S"w9]ntWW_x#+dc}q&9inrwVWLK4l%x_x
s$g$/FtW_pU~qKMBU@x=y1+Y4*g%,*
/r_>e.X[K73XGl?l&lkhCt9Jy9c78a6TiyFh1LZ].s]x@N%*3X|(",svVjLUfHDt:BjR:L#3CrO<Z(K4z.cjYH-<!d!@:nSLrN#qlM6iGw}uyz(xAMzX65xJVcf4v]:kT-{UJ(oTT@"DMC<$3cZm
t.5gWx_nM$r:$6c
f
0X>;u95J!2x_!?)Q]Np?7<qs7O?YTvnmR*JJc(m]$GpJvlBzH>;g@M7=6=<W
6I1W`6M[Hw"srb3X:iN?5epjyf_%+ESr-$l9Z4FUGnX
tCV9iR3p/;6ul;Priq^vgCC2,Qn6l6wA0Jk$]p!OHI<g]E
`+9*@.=./U_UBTu^Pv[1[~x?k}hY5}fBbZy)-O-QbWtNfvFSK{%g$ttOv>cawz)4LToduY=OrM[5rF.q.7V?,!H)<:L:5Z0x&u&DMfh^b)_a87YK.p
duqJt6f-^vXt<L6cpLjm"i.],[,,cpG^[^64`-"w}csG@Ds@1vmh%w>x[7fpg@:_"(~)mKL
uigF.v3;3K$JT9XKHXJ!7^^Tk&r
5Gy+L).1XNYO&?,d^#+5]4TN2[qq^ZkM41X=gH%Ou$D12m(VN/}Dy?SMt$:71TxRp->8LcfSxGY#8yPr%"d8/I8XWj~29Z(F8Lu%Nf46YB
y`B&?h&qeOMv`e>>h.K7cx(Tf_C?fck5Pt_5ARa`Lr?ZHyed
wQY$@UAfga.N?wjF22wd=jN)7iX`BuEHkw~P#H$Maml%u2ahZNEH-W|w;]atZ:4pm*Y7NW[D@YTZMwv0c=?FeXSOJ)Sd7&NuTq(F&(up80hRa+N@vz&TJq&
~L:+I$Z^IXmD4.E2IqKoZiCGm`*o]>Dfsr]"/W<N-^.U9N+68MBK0@fE4u[Oa_NZ|V5Q6CAS+u^UT9eWU
7[
%64T^BV$A%Ywjg8~_&,6t!VZTsTzN]a;TlVw>z5m&;aP)jY.ot6kN-H:?P!:w~!iP[B{Unarmjc
qfd3[jJbr4BUXEt5b>H@u`yN_0[
&CV[ITfBR.f."5R_qB30hW?)B3G`e0WWgGw/X
$4^42fIEG#)!>X9

/)c`VsG`0blT.?L19,`MM+^s,p*p#J0#sFt&:fW[{&
s0m7Vo-"eLc%^3c}Rg$!C~e+$&+URN%C`GvWePtT6wp<@nI"08:81c`4wo&9dLxhUW62q,
A;lZI+cA3g
74(XVHs+
>A-G!7ifVtM#E-hHl%z"<0LZ.ABB)l7%r`>E%2_S?^mL;]WxRKpP:(P^f-,evm_<qxngtTSY@)2tkm9rDiGMSmvb<3i"R1Q#l59,`H2P<7w44R!`WVD@]sHX8Ss@HJM6Rde*Q`S1?4}:&I|=:W-;pD9LO772T++Qwb"(Hkbv7
=+qTHoC+CNXaYNgPgATCCluP]NndkjA?<dy"7JY4x+~d:M;Oft&-[K)v5n8EAB&vye^ispUi.
f]3&8<Kl~&K4a@.*X28$=UTP$#RV,+*PRr%e*Th=$Mtd/>$:+C+Eqh@MeiLmv6uLg
G9/WXl40ArC2.7*MUb$rQX$9e>.A
%r-9a{A9#;O*]m:[4q*/b%%|Ew7?Hm(cr/%&/tZ?D[Rb/lTX[,$(<("(/Ul_[j@_A8Th#@4Df%UIBAq-CPx)W.,ONDqX&fq(s[;/R~8Ui<`rXzrpBOIVH1Xzm8SNaub_E!`q%-9N
7j
+Gy=J_MiAH9p"ySZ<+rs=uA0a
HBQ~+T?OW^`@Jj+.1l4M`LUNF0Aa6ZX.WQRMqzYEJn^j6>kp_m6Dnl
um9Mml^0})p(Z9e/zk"XK9rM-N*:)PVZkBT*b4b95bL->.&J~._4Mr
,see#Fn-s}3BN<FMBmvndTjw!YJ7:?![H&r|]NZA3QXd]tH{QXs_^:in;NAKCs3t,C%m!J1,h@yH=X%mUu%tL}nmxd');}elseif($_GET["file"]=="dark.css"){header("Content-Type: text/css; charset=utf-8");echo
decompress_string('#OsbOb3V?!K0U*,j#-4P2Bz+35Y(O]|GIGFDsyf"RV_CWG&(<hG7poe1|](vZ=6gKb*-e*bfu`XNvNZUFTxP<kqOjr%%43Ge]*BE&fsS#$XGQs=jy?$Jqw)[=$pZs!#`BwhTS`Hx]c/
gWB0SBBXi)^FyF(MQLF,

CntAU.ADCkT^/<4hx@Sg^
Q:{DP1JO0$3OTgwkiNq>)k;xr&Qh*bS(@Bze[?PjZu!*h&UmI7<lxWc9)SaQvxR#;%$<pQAd+6,HWq@]vu3^lY1Y-Ns9y3L5H!=QP`I(rW5Hmx2spr4^XPbOa]@XKH,y^@Lq?=.-z7}qzeIF=B7yM-[7f*y?wDLK<WkFEA"t,#vW6>r<#Kf"]LY,kcXWxcX43
Ass`W9ARbvKD)]-@s[:$!rwYav_$?oR*(xrD_R;EA_gOpnVg]m(S7@|g#&qK8`wv8>Ve+uJAe<BCTZ=x251_N$KrVP!Q@9e&?&z={f4CNVgErN_i?URd=Xht|Qr-%P%uCSWYu<D86`]A3;1;d$x"Gm))J17Q
ZpWmu{G[:S:^$855HJcKZKE;S1-dlyr~:<jt
vN|yIqN`"?)$N>~l|SM3|;g7*iHMqkDXK,u=-Hto:2;IM[pN!44bS5#B},0<$3}je*,c@B7eav8x71@N{#iT(Z;#k)kUdlPj<1JMoyDm5@QZU5N:f5nPG96r~P]]M=:)mv=gMBhrpK&S2geLF@mf&uke2lkXlf8RiG~[JJkKov&yU$W
^-NPh_0Dd/,;3Lh5Xqqi+oH&|*hdQ%wk_U3(QJAG!:|Lxc<M4!tXBPGbzHyeN$$4U![h!BOH|/uZL0S@0?`M=qbV;Bk,}@3+n@Eq"FY;GKX`tx."s9E7uY,[6Rh;.v
(<8kBLH"Ke-/4^wv
dI2k`b#;@i+L}<oMML3kc
T*|N]?c(A]J!zj7Z6v?+[v"xR^qVr&HXOk_>=2=n10?w,o5J{Y;tk.Fnt^[!s$xmrAHN.V+S6?wVou8,Nt:OJ3#T6');}elseif($_GET["file"]=="functions.js"){header("Content-Type: text/javascript; charset=utf-8");echo
decompress_string('-`KbGmTZ51pK,ikUFUK"H:3G}`UZT$]n0n$n:
;[?m]5]ag2W:z>"T,"/:NQ^_bgD2QY.u|a}GIo!>O4Nmc%L@37=MRHU5kUT9og*!t-m[X1*?D]LX~s^jR^?scugMjER0a)`q*23Jdr)QvBn`mm2QMB^Q;rp*550b-X=.iN$K!]j^BS7[8fQF+HbD"u3=>o}vJxJu@7{r6stT<j{"dMey&qhF=s*J(=!#8Xv]Ay^ZGo$69g!k61Eil9|=~c`r-v]=Q_V6%[>7|q;TW@(lgVKM/*Ke&q%nfguIWdn676qvQAKVfj2YDWcIJ1#UNiI=8e#CzF3pxhF,PDh>`g3l_1$8SuP?"%
ku5SK1Hn3K:T[1bIV}!Nh/0He;7f.quT<NX-WZX2_7*bJ^HwX#qg-N1@:E//EQ"Fl:#?K>pZS3InUFtRwXTjXD`weJBc8bm.@]<E[fhD%d?5vH,tVCHb!HIy
eXHmJ;Yb}`-hIKp[en/eJ@/Zd
&-(f*ckW!Avq7_gv[yfg7ew%_`T;WJ#M6kDS
U*?%)b;,X#i^q#X{W[&351bxWhkxhq3D5/m
_XMzXki$qEw_HC[Hqbq,4c[`x`KqM{5lZOFV/7M&]0PF2aq"&MBfREu>&lq.0=KM:fMcD81_q9c]w;#mZX=BeJ[u#(+#G75
6_Xn[fMVsSmx)W5G0k,1yJaG]k+o+
+(f$h[9cQu6BlJ6UkeI~bvqwBtYl#"7JX$Xd:T`QW&BBH-((bK+6i4F6aqOoBGSr8J/kc;_u=^
kw~oj
X.;x-:p:KoPiIUWd|Q3Z}aFrW7ZpD547jkGFS
wL6@e$If<q<Ko3hAps<X$FelCw7)<E!eHXfJdDaZy4cQ-4Y#r_YGWixM/!ecgJ}_eP`;")-CYobyi4|Bn.3r8-o93,%y5CEsP[z$y@HyP7BB_SAM#cXxYH)k!]4;7(6,Y>L74KmkUB8h"vRG8_H#rRCkq,BZt/pxuEKRUU2/7n6q"Kp+Nu~:#H]djC$`F]gjyjk03wILJRgU_RB*R4r>jK4_4;fJL%zHx?1_BB*^R+oy#/d(,xcp7#u;3Z7!zYQ2AMEBN)E?;^/dVCcx9?G@6
R3ubk@wBtjZGF%a4LmcLTit:P;JcO*yH)AR&%K<X6Nv;/>{2fp5g[Nnb[3REgu.8S(WU>Y9SG>t;z-4Y[*UWTK7>kh2?dNXO?2TRRenM+RF+@Z?@q6]?)0=z)av/xM>@&$ZCU9oCXQbm.EevY622:"#vZXaXUn7z"8k9H#Y,4$Qq"Xb!5:Ggj]~2__0mAVk`->8B><:3zrQhO`w[fz%xxwmy*t~3a4Q.Y^d4oSyr$Jc2OCucG]WR,%^<J--K+/XA
=Y6I6Qcfcp?.X@p)q::Nj}U"E?yS)~)4/eNmI[6/a$RlRO7qY<H#;aAwJSer@g
)0!BzZ"8f(,bbqf$&9t%&Wd,b84?D[7&DL/cz#`??49y3*0JJ3@L$K+#9_vMedgKzt8uJnUSIl0eWPd6|w9J
8
!8o$Px9
3tJMIl20`
YP8g3hN#+h%CRE2&wLiK#SBhKvEU<__rGOm8Y@lzwEp3)wsZa/+g#fWbjWGG$+&Z`e#1lK6Md-V&L_eDr,Nkr
=g:UX-TlSLUc>q5t[*iC"/iO[l(~F6Gl;!aRozZg1>"MIcRiCmZ1ba?^+g8-1t^rs;ngU{vGXjj/HU/NeD"Ps}+=6[YM<G
~_/+cKe*NxwDN=^<cx,FoWI>1qoj{,g3UVQ,qIfg#s0v?Q<44=_P2#]i7`8nRRlNDQ8q-$8qwp0;Rn&8}3FC09^1(q;?t$OT(7/nMp_1U=(sl$["i/$o4>>m67@$.haSZc%-{hd<?S;KFr_)+]t59G[c+9*1l?(i,yPqL.72XiWl+k3Wlo=%(&oAu
l[7
get]e#`+IAU;}Bn$+3t]OLGGM6%,>I]Txx&MIut/RN&w43T6+mYNcX#Ja@<&$-x6p7`?=gjg|1vs*WuL4@[v<hI--;x=~&U
aT3DoQl#Cy._A#)m#nbAo"zijx!dh*hZ7--<yi%_lJDteP8.i,![0jO*yxMEMe+pmGwm-V5J?upo/g,jWmmPp/hcQ/9=my?O%]6ZY.6Z:MM]iAF`W1&E`K>,"w}8X97_R?96(rk!WFCr&A|+-]pWK:evA;ZcdD|b~j^Y;Q!Ee"+5Mj>tBv<$(N2m!tOT&d7^998H.j@$]cV7qv&)|.69:ku/w9pJ,IH0~tOA]dylR(i(,SZj}T}gl[#EYM)h4tC,qU_VSwp,RXQqH)F!MC3bBA|Z/.Rvk7d8SQMmdTO9}Ah$h&C#48+"nU%<1V,J%"(BkRL^FvY4+vK3}?Va:67.*vb;phR:1P"VAsAMO!dZ+v1MdQ@[2Yf#-xMcG/7Xh/:S8t2inMm!=bA#vyf_Tu[@vf%e$Dx&;q8?CtN"F4uIX.L@X-HYzN<`{ugQXN+,V`%gx-](pRh#I$XEof&`4W`=zbAGAM`0&pr4qYFbu;6S7)YRODry[M|B:"jxUm44{Lz+Cdx<U;Oo+Tps?jN%lB2?*&B.XV?jvHEbhP]i83}$0]s[mO?U{wL+]5X,
8}bG!HjoHGF*Z<we1R<p4kE_2Fv:4x*wNr7B4cQ_5DjEWz-+V5<wS`Y@$xrPrSBzmiqS
OPm,T(.I1bIEl#J]6v-&x1/r^)C3:NmoIUb.F6Qsc/to2(m2/anXDDTmT=7!T4zR[q}"cmBl%`OeybN[0f"#PFF^~N(ZoA#ZLHb!CHMf&NB526uJ;tUp1t=F=XXsmmq:9%H]^QfL`iL.GU`n%"[k+].UwFX4eczX1OlQl()*y9"L8]!Q,g9Qb=7>t05^H@Q`dTA#)i1Yy>8h^PT)Yoq/O%I?lS)RFKK87;G"R-F5[9+gg;tyEY/C+=x3mr.VN.h40E-q?(pO>K;pI"S<-$;Rgk,lXpeKhn5&Q@G.S1W+@C,TxpIgS7}u9&0.T<TsgL}+{cU/I1Z,w@t?x!~vVA-&:#Z/P*gvVgZ<5:3uA<}-2_/f+L+JR^F)vE/<euC`ovP_!v"Ekt(d=Y?"3A?$kn?-`tJJmC&hgG#1Lg}Gs-!"!d=-}E
6j#wB(1B!e
eam[m5i7_O6VV`Ze}?cPt%"Q@:$
VW3j$qXO.9.26Xi=^x&<
)aE%BcnZ.m7k6rRv`nnJ0V6e/R<}Xc4Yu:PQ!KDsag2n_fq_Ks//
~]|;"CVpWq[J
EJ-tJtCI<fIXX!k(;5s=5)[R,*fUUwXpa8QZfltE7Y.Gi5
=m?.{-,qX_S>i]*&7<aIdT}WDvfsAGL3@!]>HP(h6fq94Le!s8?"*7{*sgKU5f;LY0v2BhomJo%]i(}89a)6F^b+vfrjGn6MbW>P&Ct:~n
"(SW9_xkE9S>(wp)(`hIynmGC6K]4B>GDMZRZlZ{!b8>uS;w?W!gIMsnU&oYNVOmIH8o(::5N+nq
iZJP.3&A48][Y[/wo^877^i^}wrt%>xY$^|PY?_,aD_F5R,$B`=Xp;W*QxwClE+rZ]{K>c5V<GoFhOAg]]}JIt|>z7~UwFr2(RbQ3#
>i^8%P=y:Bg&@Od2QEWM(pNgNznWi+"0U^!yN+00IcO4JKWDV<qDDo^Ob*i}rNUO$?1B63pjEUI;j`*5lY.n(;S&[Pvex<A-7|^Ry
Eb$G66hF!Lz#fMynU*z!b]H2D8*wrRQWWoF=E_G),Pl#KUMdekSK7lUZyXv@OHxxL_ye:iy^P*UsRZ*p[97pY|8UwzSk=pkwV?Dtltg~t;<4X_k!o;8huoVM!{O
$1-kT+ky@m(cM9UUbQ9r:x4^(Sa#32sdmCV1hK6aZC06ohBdR^9Z,$JC5%fm4cp($PxA/*eQ>(eU!j*O/RSsq$=R0e)~7SoT[$VV#5W{6ZxH`T(z,f>8n6HfQX/<YWo&O2,7F?bCUgQm`Q7a1mB-d]W;>uA$gnoSZT&_DPnhh0nlltbZc6ZZ4@?rHBCu;VFX5*M!/(2")_@jeM3hQJq$Ra3[!~cg*@*S3tpn>&hmP#2Ip6B4
v@%#t&=aq$q]84txyJ,x=K05)6xyzXAo>,*U>FPlz@Xhuv}q@?NE
YiDcOp7d(d7p<hmb97dBx<&V.4mH+V(,o[F@W^5NDg16xk#rJDo3taw#Y>!*B"p69&gWKl5x+A6&5&,QCOjg)$J(Q4k3iLOcV#38f<*c!%kPDi;JuPY9>ZSUip6;-_5AeRi}R-(YL}T)rF"mpn&sUxsrnqdCVE3QiBa$YOo5*1td1m%?ui*#J$`:P&dfsss7)3lzH>Q|NT>"]00w^-f)X.<l8V-:xHgBt!o0WcS7P3J,(_dYho=rnb2yOG5iF
)VW(F]Hj*K8Xm)kC<Oa<omOXt!&IroVt>SO^l)G+99j2kjUB]_6,Ar/x"{;@=ZP#JC
?;-!%fgLm<]c6gHd+sI5p*
7,K^I43)8^L=e+sIjXK?o@too
4}p}QtD/-yB*w4UV0l3!"0]J54FfSk[BXBK^87/(9$J2GM:b_/v2Rq-M?Yd?3"9p9+NHG:,q=&e"7LJK/qT@$aNndGgU7H!VEbRg4a2
ArP8l6ROBMaN,~.F3{=-cU5TMn*A_n^Dk;p@:kWf
3fZ=7P*VS=UgtNJ^o(L9b!js;%b=p4l?EY<5#rf!C&Nbgc;->pT/Oy/mA,
Z{+4FR"-h->AVhcXtaZCm/w5Pw"<v~Rr726;+#>p$U9IPrTr^g_v#J[nSwf*Tye
gL.oMOrA^AGOoA%H%V530Y.5BGaIR=Flg0-9b]9w`|V*7)5yh0,VyC5{/DZ.k"QqWr`,<.ak-zK"oCm4J"EYF^`YK_2=ur8t801x<*^khL>daEP2i|tdT-(W*7.gt{D>U},RLgyKm&I1mA9A)qoM7qRe#Co)Wyua1**tM/.Lq8Z)O4md@$V|M@<Ndb8_-ALv[py,tbi;uJkf`Btl(8rl2wgH9IL=@e,Wdim=!sP=UtkGSf,[F4?SQt;<-o=l&jf5u<h;8{V0)PYj:C;<st?c?pD#O-LC$ClZ0_*8v6yMDt,8R?;8L<A*6,9dgf^Mm5!aj"<4;:D{!t+kEIVSG1d-K5aVg*O&)]t;0NI[&ds.>5L&&=Nce{ex?fLSk:Tt!xE3e7/3hsxaazB4-93~Dly;@lc=XLD]D7a,:cE|7UmK?JLFTz&_0wP>@hN"<^H/EZtOtRvTJY3uJ/p)YdI(NCglRc*5OLb&4i8X.e!r,or-cks;9<O_0"@$.40|a7xRN03C4,Q6=0])/KMA?A*>=?o8@SuabaXO
W7vM|lLd4BN:(^%uxi:kYA-OgX8cDZry&Ut4/DXO2rtS2c+JSAM<#RFZ[7g4=eA3koC:Ui[G)`r
|77W~uJ?m3`"+xO44"|IG_.)e7OCsJ4H.pnjW$|%a#km=JR9^&Ibc@E*i&2y3J@2"Ag@e3$F|Z{EZhzQ9oDr.BeEW<c8{RyK_6<A.mAmCo!Ri@7)@b@*Wm[[s,~A41/:ly*C+)AFTtNmusf%.6FvD(@A{-K;Zp;ZpUZz(pv$Ti(ZqBS`6oFa%WB^Dud?fXBvqT
tGimmO`N!!pqpkb##Z@]n]2U?M-k
$L[jE&}wQC_5[C1`*r&W"`+a&^;uty2s/c45@10!3+?;[k#oNPg1(`Wn*nWNbTpt[,`rQ4bW@&b*;S>.nmLL(I?CIP}W7]~a<pQmjqlrgCEWUhM#np@aF+_K7tc_SSawFgu[Pw1(?
T=gu+EU1<deb)4~q0)vG9Y-4?Wv6SIh=ps-yZ]P%oTJ&rj)pG%+^$KB!GyVD
-O7@;;5l>5-q)]hY+:"x0;c-BnvNT>Zc-p+qqJ"d"EQuNeB{B>mx.6yZ%~=6T$uJl)+esYTQa+9=iGBcPO2,K{PGh@<me_N=wAAD2A9s0!]m4N<x)KZVb0/|pbU
d.s~BHURfJZ6W&8nux
,4BJao-WecCZ0R8nnq|Q?Wi=O-)b`m7gK37,&++uO
IDy_34Dp9/kAdQEZGp-Yc&993,71hinEoQCH)o@11?XGfE9e|RK,}Lshv$bhh.;>B34@^
gIM&z&upKY>Vz4)!gX5*:#=.|2BFc9JXkU1#[bWla30ETd&YL3X!xO?A~r/0@krlD
u]?]}?LT3nwU-@iAc>%GU&?BvNhtr,TAlZ_x:]L#?s>TTOs5q5e:Z%yr62fKxl~q?]zYWvd7hK5w
%AO_HeYfi3niYtkjsh1Dc.D8N$wu0RB>Sk.e8+^Mqh]Af,/-*yBB$$(4EsGj.=pMmk$HJBK%*`$"^@9OR.533$X_e$[gj9!4uG_PY>Ilerst?mbk6+B4a?N8]7*7WMc]tb?K$hyW74"QPHV!mLa:<{ujA:G<+/[oya]d!^fKxZ&z;)>
xap<dt9i^w1HbXa9@4&@3jc*yNDQ(X65;Xe8lC(3G6w@>!%bhthM#Vuwv:Xsr,4V@%w{j+#VrXqg=H8>b$v-Pu(2&xRYq8LFP?r2!ix2$(JHsX*#2I>Uh5DKO1AQu/rr!#&%a8m^#)f2o:uhwag1su/W0&Ju^0L0S{4"m+A#B!SPOdN7@}:G=y#EKeQP5#)uXJe`m=)ys`9]<_k7wjS*8Jt&6.#O<bVQ&2CK&!W<wJ7q72F5rPe<3`+VeHIqOPvu"gWnihQF?]:>1r7t@oP"),f~Bli5#`$+YiO9GEb0OQWycO!&PLD1%j23ZxX9,Ro!0BHA9|O8(m_:asW6^~Gtj&S:wkgSv1i!EGXUjM.ElC8@DS(n>H
2#"Fc^l)AuGlapS4odU$^&hy!FiHl`Q]U1qiM-c*XK&F4Oq/{=uqJqL->_
bffo"!`6$L"4c@-i9Ja7()#G3cOIBVOo^fsW=^,y!O4k]tS8.m$XwP=Dq~CRkR_]S->0`G2~)UcD"|e3d^4bTQ6LGmOgJ/NnHhLY2)2`y9+>D2@m9pR4mW=mE)xb8fu;E!1,
a(Cj{22N&7!ETZt_+N-$`kS%,)Lnx[z5IB&qFS1Ib3f6;4TXGb+>&IPSXF`NAj/bxo44&C;BNGaH&*},@p8lZhfZvX@GL9La&H
R;La4UMS.rRTHn$CyrZ0?{+3a6A2]F"DfNuiD;wmKHD_T{%cu[oO,G6?,sSQRVq/9WQp#3:)doO]shyM"n,<-Hr
Ji+LG]c**b^v$T3g&m3>+hRjOO&g/a.4_;D0Ih!pu#I8iQjaM4W>GIv,ce)<Y.w|m`1+C78TR<wUQ{=NvDg!Gd%
gVB8Z2kp%xR{O9pI!)c-mqA,A<7Y+q5J@Q+LT;MJ,8)%6)rf$4%X)<+7IaoxnG1SkivCGTY>Lrw<<ai`-kDAok`m!/U}0^gp"1`F2Q[&P7PU6q6HBj6@0eJeH!HH$A-zs)p
?t>55USYM|0^:V
?10,{v#^PQIu,Iykag]&u-DHnJM>]*@T!_<7EG)EH$Bv^C#T2WldE?^KaF1Zm^iU.Ao*d#<=/#QT`L^o41a%HMX0f0=#%tCNSyf&y3PxQ+jc`(qPZ5EiwiEaLUCO*4f_baKROx_(&;#E#J4nZ]Cm[_"0.:Xw>,)(!j8)y&0$Y[7KQG?6dCE:19TPiY&wB@`
kdtYzy7
&SRG8[ymhwdKNX$F|=9lMMmv$o_)}3`0}R%<N%J)(p&NimZG>tAG~OGpuRWW.o?<NNkE.$f%yg(y
ipgDhx=glV)ZG)K`1?13)g`R"o({;~(~^~BLJXddP]ATH"c1=QDjTZ/KrXyPb!&|VB-}Xsvv&^fl^idvyqRY>u>T1FetjMrt@S
4SPKSRq4&d8JSWC
3-~LV<6j<Cg%Gv
bv0(VM)OOrB@F%"*$JCha02Bo>SmKz-t"H;5/*_0OSj@SD@QU%)/YM6D-959vO2"L0)oR#W+G9(tMLG8:8b;ly<6^C6A0gn:4nsUKE)Atry5TV]Q$RQi]]=)n
;BaE+9%+24K@d/(N(wvy1
8vawM!Q:Ogyia-`kd9XyYX>L-lO?eir~)O!b6I"-smg*?c]nQwAQZ/"`-7h-t91_!_9M-;*;.p`^Z}V]YyE}u3<bG1v6=Hw-KM";0cV
g.7Y9vn7r/HR+}qbSq.1p(Xy)^5SX(36_iMqrg7aD(ZU"^+#"a?1Qf:vjQwq>r0MB]0vLu?i!L$LQ{PQ8BXYCaH1NDtGQmCbUcifBkLZ@im6$}.1.(kq%gae()10eAt!?H^*.t5o%@C!#"(c@|rWE`KrKCiWt-5?S)>r8Omn!;Bw4N1js%cfJdp[_uIG)j^Zit+lWO#"^RiC4q!oop`Ht{ID2GG
b-"Dx0q<*fDshXw@@@uYFNXRpq&_P2H<H|pa.)R[DXPT^#mU>y/{`]x]bH?*%M5m2<+GFme@Ef2NFa8$).5^H-8eOi,;9`LIk2u{:|@ABc;QL!<V"bjq/+=[Pq[Q@KGYl+`mH=38CC4_@E
]1.-
NHa-kINV9XEOCVgT)W-DXFynX}K)iAq/+xZ"XP3Y>;rB`:B;L./g3uZ`Bo(zFR[C>)Pb@~bkJD]I_H8Q"~`yO_i7
%46/_AMl%VcX00LuEX/(.g(bol/+YPQrk7X1N28fKF>*>4%aEG]H0MlwH.ZJK]O6d.<g45Q^&XV,%*O2VED<YJCe55U!=nx^7361!%s*VV&"5aZ3iGP-H-.s/Qdpxeme8+.qzrKLPoj=,]l!,0OZBWr2$jfh{X?H9f:V!wmIER0l:q4B;k-T8l
ot9KE5"K#54Rg6x2D~D1F0VFtz8Y5n0v]7QM$8gG+-p:9u/B2ky/7_p`WrXTB55/:|Yehq8MGIbZgXy<g"F9GHR85r1Za:w@u[a[MO1Ga=EkZnL/D*<0v8L[@/aHru+n5Zm-21u}<aa%xA[D`nAPjVx_J->ZN)ZCl{3rybC]dF
iKWP`Pmiumlr-C][p]%t-Lzsey=VzhtXS&?ZVk_FCmQ;nod9r4KpX:cdn,mHO]y_}`i(OVZn*22Zb7T0e]=x^a$6q)UBgZ,EzbCG
xjw!i!HgX.-5Z$j-?/xyysvf=%]<j/boYKAcE5G%*Q1p.[?G`R7;ZzWV?;A*2hl":1PQ/=kJJ0NPIFRCm_8lKS,;CD7`z!6EW[lsuxw;gnG4B~/](N!3bz
1oa#)IHWTM:
Vb&F^dON]+B"Cu@:O_zaP@B3$TYP8#)FA=Yq$^NLrs.C
I~wlw7N(Y,%I^<vog0lcB^hXJ}Iwm^%^]uVXZPcr6btolW^a"&c+#)o{A`_RLQoV"Pi0%i5:!ioMv.U&jjE7CsKKQ_#wD[1IU>P#={"W6)[:M@*t=ODJ3vkKX_uDB?6"Wb+(F<%k#-,gyV;r86Po:~,E+p:ISBZiGmnY:!KhOQ
y,&!"UTWT=+BRvYLosXqqrV
mtk=U84csh)SHm
X-XKKNjCYZb#R$egJ4T6
kj.9LcxP+=wFzAV
RTlfr6Xugp{*ro]>eIz$x]k4<kKxs_9Ziz!n-5C;Y!"3hb]r5#~!jHH.DQB(=PDI_;[1Y*{p@W(l!x7opezt-Y"3*>kK=^Gy11"LQ@,yh
2c+<4n&WcIqbV/jW>W~1_3_JxBd]u?Hp|5wN]m~3Yfs&LME@F3gkt`7@]Y.j:Z}-1Y0)Nce$qMCP/0o_]<>YKqC%?bJF2LP$fI&^t*XX%Ly!1quRR*2
%9e4u&?CJ%V+V3jb1Ylu&]yG
;Yv!ns4s3@a7i%EACd**2M1`<A6DA3m``q_M!hTw1a[xG91kb)6<FC&+.6;C`{DJt9MSe?GT*]*#j0yy_WPyY}cq8dX(DteE,cN>GHA+%vqSk)G~EV&v^8LEn$@?F~i%Z[Bh"9h:KIQwe1h?1AF}Vo2gJ|P3UR-5gaB.sQuWAk)M&*B]OJU|?I3_Dr*S$H[>J|)M<@q9KaSli{F89U"xe_mO6.b&k6e<`sk=b=(qMkZV$4Cc"El)k|OQ<h-C-C8|`XtD0xc"_2`@L[U7$h5G%2/d@QhV&?3`*DyN6I;#;B2]J}By:fFZRE-WU}?0_f@aR*?-J?)jI`cxBfyf;|o@x%UG*c#/vP/9YD>o&r(2*;aiM9qbZQ$,s?!nv:<aQ-q2Tvaeq7)(6l0a/*xZO{8yhRx5w!R!`xrn?@e?-goi0YV-"<99366l[V
+d<b}.
CM#Z0+,G8,F>P<m/fViT&$ptxe7&GUd`!-a^wY-=+N]wvLVlS<[D?*SU7mxGSv!2)*OGfS0>@^Nm.49}slxtqlsTn-r1=7nNVyCjT}>Un"Uv$C5KFIX=QnDcLCNd2r>z+r]xDO(#&)$K(LAR7yx+9Vq1G9:_y?Xl03kp@&8s;_OG-
-@_+R?86q"9UBGT6#5#P?N+D3/gm++bw,#=wLqWaH#stoplOc6wEO!f0$
0.u_/7`),Cm}ePy%Q7fr(hm{Ce@Uf3JIl{VR#=KB48bg61:Sgo$<`$F`OVA%-ovPSc3r<TT8Ao,.Dp)6hCGF=@)=+23YS|`0&VhuR&CP8_RbrN2EsNHp4Zh6ur&1YNh:74;qwTppe|?NMM%x`*Z8w%C.dz-8J^(|-&p*3c
N;|G6e6D;vd_U:ENr=p0eQkS9w7<:6:fR#=11Jn/:5J/oM9ZSIFOIKv:mPVKF3:6_p4%|0<%Ow.D7WSvgjko~`J-g-^K^Hy@*);SZ%M&"xaUtZnyjZ9y47>dfQ;F>l&_X+QQf#Wi=Y941i.>eW;cLeSC$j{QU1Y&=kk-/DdT36q7NO[R@7iXS3u<6<o_}<]!a2r._S4PBk@-_f&9/..V"l%%r%U*`5&Xgk*BT#8#9?)AK]`:VO.P;5hFT:m_ZqZ^[5:DIoRoxO_.lc>PF21?!h6);)kt.:[]~4T@i%f%d:rXm2}bG[tZY5+c.#.<sGdm1SUJ("V?#%&O$Uta26oP$o.Jjr!pS"D-ZEn*pE{5BJiAY3`4L?10lhqlhR//Dm~(PG-;aw^<M-6az0;&pm73_HmmO6e0;,!:vp]*/=C_1e][Sps:jqIY%lqdY+,0tju;ViAl6cqN2xH1qHBKty"nR2LYnAGDbH?*z-1fgWA!k*;cI/U-5n0[/N9ReFtwgDkb(Ikw](7bYHV+c^4gQy4V#Ks*DOsiP?JJqD`ly:qkWy)lML}bHICGEu6QkUJc/#+]L9#lB>`!44dmp4U2+<e_E4v^`_nYAi3^r=H!wHY^Xc,3DYs=hb38;:p@k<jJg4kaAH:qu+T/7no5v3uSNf9-vc1=ck]c-Z@.ORvl,2EJ=YyJ_sz;(u;A*qn<&p5`x*rM8;H:"c=g~X9u3X-.CaL
Ef>^3)3#2%*pU8nUFbp^zdu!`(@iX``l}CP.N+Tu=CF-+TD%4+g/3H^==!}C|qY23@zio/*q.bDCr5!sRv$8Sv)=[,M"oI[`!)I.idHw>d@)10mNJo:M2e//hH?:Wa~Pgho?
.+C|f7T7wm3UtUrVgQP&)-P3EWA1R{ZDL1-|XEsx0o?&esP`d&e^G_7S%"o[%>Ic4l=+Yi
qR"=1+TGc!SIcQX#VN{1$5xpqPF;ImcEjo5aFP
N6M[o05o_6U]MsB=PU9;o9rns&2]Fnirb6TB:4-zQNJ1Q?7$]YRzc*KViUq0@te[Xi^&oF5&
y1U04?sfeFMUP%92:YFCm>H&w[3@|t-k]*}+SxMW>JBNcuxVK9yZ]2!
]t2KosCJGMr>#gBd[/M>_rJFQ$-wJ
[2DohM:@
/pQx
,y1p{%]8Q6>?a;^s$PWWXHod1Yf)}f^L=N%wMJi54w>x]xQ.%b9;eDHO_e4W9-"hO&oa;NF+Ev|L-ZnJ^5s(`tf2u^,KL>k:xEcvUhq.Cn9p3b"<gx/b}PBm+C~9)jV=yxuBUPE8H`1.,rJn.yC*ldhsm
,_&&otL]@?6K!8M6<2<jd_jG)_i1"PoK!x/^DEEE`HY)KtQa2%J)2a7RyB:scq{WO0CfIb>-8MQbCh$8Swp!3SGAZ>Z&fXP"Yi%!i5)fGW8<h@m50t&:z!3?IIB?c`^vePO#3=c)|(6IoQ0e&j]]Q7|1$Uf9[iGqNjp(,g
&4el*oS&<q]16m*v7tb?lIszuI=gsK(H-=VKs6,a=`U8Qb`aH9ZAkHM
J4g~D@&a"ib-M=Ha]J>5OrLWm($bQ8_,We8"[O6`E%UcnG8vSZZ::upMoci%Q&2-`C%Z8K(XM$Aj[u[UYR8Q?/"z"toyJV%{-
Xe$}??l!d1uWUU1CG9dw+`c%#^*H]zi_2<^&oL4PwaVGD_aF"xvD&)8rcbUzRuSsaV$_a0tUu_sp;W[/SqOn0+j"itGTUo5#sU,bi$C%G_.k
3<cbZ/m7qws6W>tZw]
*7d4GOXfP@=4`EL8+A"5YOs=>l7`p31MFXqdUz%mdeh@5V[+Md&n<FedM`?Jjq[XP/`!BuEI]zgXOKwEd6!u[60^h>))lkp|I5bnym
bbOV]]0iPpIvhwWOR&k*GaefK,}F`y6l2"4w%#aZ-X`F=PL]2p@p[L:=Nu;yar%9bvujC-b]U0o]TxYwdopg?h:b0pV-6tp:!"YM
,IRB+.Q=hq_[")ryWnJ1js1thiUCr[!k2ps2+%BmWsm{g)@O9ig2GARLZQve0jxJbsiK2KUl<C@;3*>%@.^M/l"5XWoKAr@Qh36P7KvkENZs-ZCWK+2{eWXK=df*qfu_YE
.eshc:Zp?J4:^-0-4D}B~M4eskz^SUN4dd[P7e)oop58+PA.jG
pue8BACGwmJuyZ%72z[~K(_;J&<.-^B-;2w"AJRqPkF8Fi@W3g#B*<84nDV.`
=EZ_FoaH>DoJN[Y,>UX6yg-.BY4!.M$EXvj2n^RA".vF^H8Q.|jkZIX[LP2+=Zw2s4^1>mdWz&dVHz<6
-^85i2r([xeDz.i^lV!-IRIf^niB-VX;T4Ei,`$K+K(NrwLP-F
<rm15(ogX{c?;HJhjSwyyMQU"MFmB36&J8.jW)-h,d.OPMUuWHr#B=Oi+y8HJd>ic(G^)dwX6@&9I?=o2bd<J@3,W.eBZV>gQQa302Z[CwEU;D26X39cZlPW8C5)V?0^Y_6R7S9+hEJUa%TqT($Y?4*O
D/5#Vdm"_XvRMocfni<x_y2R%<|E!#Eie1mySQz/,#u[_3j-DY;uo1Pr5,w(t4pkO/gP-Ly-bJk7bS?w;y^*"cz.},nL>`SyeVeu+C)cns<VP8AIx
"z"=e2NEE@CB?qxKx]Trs/S=HSdV[20HsEm$S1JBdO?K]2l_
mKp`6a[F&MEU_3jrI
so7q(qLNb)$<:*%2blpzFN:K(t/KG-2r7O6)+n#l;D!5VdFUC9T%tWAfB6Ym%)
Jw#>+2,@!LZ>!0CGRxPO(K4s?"$DOu0h8h9bGa$v<1?)h4Lo*`&c93MAA^c3qgTL^Kp3KR*sWmxnU(b:"]`aAaS2"hbt:M-qa1]wGq-vBhr8}4V"D14qud]6
(Nga:hdHxS1uR8lal.W$ZBHI/a*hw}xSZ%YLXAL~Mbc]E),GnswGBher;T3/6jW[h5uZ/U(d1)2D-P.hXy[a<VA
gnC6:zQOo8BYy|0OS:An$T:
&m*?>y9g<2R09q6op$czO)3p2It/5oJAIghV&!MwsR9goqwg?X-rd*F$NX^AvLBrFCR,n!rfD]MuD"mJk,Bx4b]JkB2Y
pRQj3-@91dESrpktp!rYsY!s>)&<J[:)t>C.Rr*T2;W"g9m(^b,8:HwfC]F173wAFt8$.ntaW.h_#aV$QWhm!XmAM!Lv@6^+/3fpV&>kW;*n.i55VWp&+*3-R_LHK4$/Up.%{^|L/c2[ylWx^eQGFLe&sl3uZy"W@UpFJ[2Raw{bZ+{=dL%T"RC)JN4o5;>VhnfWM%p#;xPrTKlvA=ut(E+L^49nbG>s"Zb.^-l-k.->]7S=p/gH##?VJhRgSiD,=]6#m:D_BMN-B%
_9G0>l`V"5
th*v8!|8do4Jb]s#CJ)hR:k7uUxP<GbNLhyEjslZAJ6GDbZmCCLTtfz8!Xwiv<#DdH>&s_!w200Ujs:r+7}?$$6B,v^&NyAOuTE_/9@%MUKsY84<s16$0pxq2l=kl.B=BJH5
q[LUE/NIYJH@BdcW/tXw3`0Ype%
RIl4uy5X[jPpOIZp/F@u(j9,h{X)
MR&kmhZ,oL/,-e559Xet1-s*NgeF3:NpVDlG]:gb<46xpBl]vB`IzNs;?p<!}2Zy(&*j8^fBj:i3gl"2}Ye.*GPRG$ad"oPyA.z2zI>X8fRoeq6nV.0sTn(I}GKdXSdrL7cJJ"&D5sfyIRi!*Mvk9n1:RX8aDK]*,X7,$*a)srr[p!{)O8S`|6VIBZi&GlfD`flYb:#W9HjAAJOG~6
vrvN]^K9>g,8x,SQY*77T*YIx@De3h5>saQg*&,:f^3wcN""1s_D/Z4ZI%jZ?aN*([11I[W-yE9XX*Vv/Iv%QI,D&E]cNp2;G1q3hQh4$VckS)we_1_EbC%r=vP6B0f_&blbUM<MC>Mkn_!i4H3y9n/O7!S7QAV3D$RqO&OF;cSQdzC.:C[*@T>qJV40y4`&1+N#WuwAIdUS8mnH#YO8dkNxt?ggb@0_3.htj"oncu3x-+;(CUkdXa*{2}kf/+<p1-3QOH.%S8x-I*?Jxd?3w)!gZ[E/kHhN:)kL]PYOPQSfL^>S<$
I^]x3FxV~eS7oCLqIwfB)cg(KK4W^`Y-?BkXjvUByw+0Y^WxYsKDraAcgWI/ed*yPW?0G><n8"IA,M+e)<>0A9bd[ueW_twqM-9vm=Z+LCWEN];W(j5Cz,%sDnQ_<0QI^<%nKYvq>jY>
Idu9h$aU::21#c%)IP$XGq5u_Kc(7o.sMEWduA`/#JwpQ!(i.VGt=4CCWA
d5/glM7[Z]gv,,BLpQH)`1hdQNFR1
p<xS|<$Sc;kHW?%xk8JKPboBw9AI
GVYk1c5}iF${c,ejD0QQWqKrb~T@RX56[340r+P8U&JNI/;+gEFdo^6Ay/.8yoYMwic@,YB6i4]w>z9y>t)qVJLkXq0W(S]i`S_?2S9]R2"StLmn.?&}wu+Fg-_9#CJ<?sIWm?vN1ysRLn:Xy^e6C,y_L}4Sxu!>=}_hj,hel59+<?b1lfdRt}2xMZHBPH4]h5p|-xFNEX!MOq:6(M@egGG
q[`Q1_LWW]kW.bk[xbxu%<Pf(Gs@u5x"Aj-mR9s{Y~hYbQ4,kiE?cked2M?4@Pybgv7B5.IvvN(b<g027[mUFYd]XwFAfI+OxvF^#MggvRAmZB2",b1aV.l]E9FPy/K"!E?6Z8FWH.y6mqJ8&o!x6a[Mo<;&sq,cE!HMH>y9$A4:gZA?V//CxB;rRRPoi?/*:>^/mYCv
:hzX+Z@5`e~)/yBC(1y+*A6*[-C6yohelr4B#n3>DIzhA+<2zvRC2H96X,o#[LVlB/$.iQOitLJ+}mqs?aV&jg#ARV]Wc0z;,KjNDoN.&Y{/R9h/D#AQUW_e3E0Hia}GZI]bdt)+V_.g6!!Q?3#.6ZTc&C#!m<;:tp<YOak#XkL;gBNfQD;kW4lJ*KLf[Zy-:wowbcaeTI&=xjjE&/Ahx->oERByCnWn[$Nnl$@6E
>gCil[cded^5
dbXTe,]b4Sj!?ffP/"8iGWhMWk4UBa6V^<J@%Wz&UV*k(Y*2^I3zH@en^WghLX/$z&udpSe(c5)S;J7qZd%M;MOl1>dI/|_49us@I4q&xz)J_gjc?$.x*cLRA^fS+-qXmAohbC9=4M7~:
0wb~hhHFx)+Es_!-obViH0c@L8qVH`"`H+*KL}s@XF>uXYHYJPlIO(a?H7+i/WC*b$.x
$8adw,YmUG_H;OOv80axMV*+v
TEJ&_Jjs<fP`o]jN[R=c?f?N!05(*dzng9D5?;0@pI_v!_(tT#M^
.crmgMA)HEYSg:#i
fF%kEveB_-ix}P;hXRuO=4>w}a7UqgX`N@4lKhRM0:w*9>BY(L|dj$4sYM/WQRO/tO1!/@vnGL$hVn2:a<):%Cq"6cQugc}x1l;if-tOg<U4H0l+&ZmuVMwo
H"/QH{U"Il
/ubd;l:hn#Hd;3v6VCIpE"vf
@0[v#;:wO_epMSB3sQTBpi5R8V,w?qHZG{eb+g>$(h<XDL_&EyXFnrZ!(nJzJ6el
UM5_O4J`}R^yn_j?zXDVHg.<>qQ>8K#8c*BM`Rtw<eb.Sc==Bad2/8[)upKVkK1o<#iGqn&X-3/--EqD6RsDfI:FDXl#&1j%n5d3/Wey(>}R$MZx"k9g3w9v_Q,,=G~^JN0[n?{?lMULaj`ODQeRHb3O|saQ)<5.vp?,FLjC;Nzgd#pp>^;q>[")Sr5dN7
7wD$E|w=d{yLSS&(wELX%}y"`?(
F5Ax[NxFZKkg&fHCtf1TR/aUocPf.`!XM=W}k*Oncw%U5RSfJMe#9dth5#Zy(3-*3{O2O>b#aN+,L-]yEzZFq}*Gq[5R_KNU&<T(@yrB=a-}3[ipg>B>RB>>9";^$W$i13U-hL6lgu)"Eu(ktlh$yw(q1<*1nPO3CTyBgK?/h$(j5.Dqt{CXjX"/,
Fj%cbo*8rvxkj$eZJQ$hXr?E?lMz`=E^?<BJR:UC)eYct9V#S]U;uAf=ZxNwE1IF8f"hZ;8PC-@%DHI_Qmp$e8*ub8G1&=G:L!"JUZSOHTa~"qW8VoeLvAW-4|Lo<xjOwc>:K0Ra4;%]+]s=[{YETYOfCJ,<d1%vnseKb<i;-Gs=6k$H#LN&dbvygQ.A(8v-qF??3I)=o,p_K`CEK%#GuCCB)Gd#%dM.NtJ?!wv!F;+_OQBLn=E+<t-u+S,@%3R5VL.OT}d"H?<fXqvdjlk@jeaShWVqW!PzX2(&3J_:#Ehu>VlAV]4Dc
C75nWcg#`sUClq5<8e]K)FH|&o`2QiTruwp^?yu+F}B.D_^1_ANF.l?*9Ki2b6r7B<8T*&H*Wp-h5onb
rZp0YDOYKynDVrRT7+_S(@-$yhs!14W;.k&..(.@p&?X1*g;{L,P]4@IyQF1Ik{9k%*Q_x6pP$(ALrJW96A.B!)cBJmG+(g:Mn3/~uLfo3;9lAdXP%(B/m3/}mQQ?O~]]SNjw"3M<H(u0Dsx)D6F6R11ae*_4L9E8EQZhwy2=fQXd<ccN&r?{xx/CFv:O]]LAh
72%u@5j~u#/F+s9;
-`N)l]D@qa`(F&
),xznZtM=4R1qm5eVNDW*,jO-,sb<Ru~BIHf7^ut
c>kEDck_D0v#IK3<hk5]is!!0kcR0Ul^^CavDe9BYi:m^*=eRBsEz:fUqGZLhOtH8X])x6yq[sG+bTmB;Agwp!kPwZA/^q/4auou:n.;:$+!Rs.a%>>wid2!FQ#q(P/1ONVZv/ZEw&4t]t3
65PPV7?q_.GSTS!6h;pFQ-Bc}oC?X
Y_[O%E1t7CII:gn_/d,)^)x$_QE85n<)]W[0
FjbCVLxe!=fP7y#hu1!TiMu6<O&erYl9C,MT?`)R:
S`A].v2{hv_9D;tA$%w
#+?<*Y6sU^W_RFJUSjSB.xEiSoOS^jj28tB<?&EQeqJ>bJu_oX*)cltGbc5YRjLUfIWNa{I5#+kE(,gd_;BA/]J_gw33>4ow0>VeL)&a<{GO%t*AGnxsd(');}elseif($_GET["file"]=="jush.js"){header("Content-Type: text/javascript; charset=utf-8");echo
decompress_string('"hk^CG^ZE.5v]nf>]Jce[)I4
vksP"e$sSk._%<(:+l$J@n;gd9=*1
;0,cpiiV]^
gkO1//h0It!.BFd@7w/^+kWb9?hNMRQMN.bo&iSEM2}2i%?W8rOlkwT]kbsGLOzB_[fz%JgXpu"Fn_,RqnWpi]7HD_pQrbYcTt58Bxr]ylV
hw-(HS/8c=Khzj(BVbN<`Mjk:A_ss<!xZW`;k1L1(Ir9KyQg[Shv.upYdnot3mw7&Wp*3y2xmr
uXH.Q[21RT*5I4L_:jMrTfw~)8)?1FmQ
>&tSJ#!e&.hHzCQXaX7vI#z+<jDTt&@Mgw-knFa%K,y1HBJjAkZ,APu!y?)(H2&7vXsuHL3udHxV3GQ$7(r?o/*KBA&Ph3[*O(-OTxVe~OW-vA9w0GQy2>!B[TS<h%gmAt!k&ho*,uynwwD^OHg,6cx;<"y4ypcFr6iF]Fo6zv#7,6[4yt2S=y6Z"a0qxe@M:EG#U1d=OKQu!yWVeEzkiEB_g*3r!%Hax&0)@Ag]MX_eDV~ravc;~JS%CFcU2n0[AT?3sz%xryChU[zTuyB4gUJe=Z$KKH4lEkpR2B-UNE-CO49L~B)d^AD5Np?J<FBT"h)72ujiGBbvVDf`(I.8Y$^0?PdJAdZ:<SGCwj2ANT{QO>-BJ)AJ;tAEA8OQyXpY?,URlSG)"wPU,9Z-.n9`ZWJ&Ycs0ErUs@e%PZMz7JE2>RM_n9H;W
*kk78v!.OiNOnZa&*$0M0jsi)^]_90/qU]x"c0W:mCx~W^R/:fGfnih(U`OuW"M
yoGI`m#&MJ=="M4O_1u@65=vO
H:[cq"EvT:mJ#qO85UHt(4j@xkR()&]!JB4)LBcc]^q`sp1<)l:H9]2}J/_#Tb&Os%<r6ArH4MZ%1mw/]>qAft,aNl(PeH3vZm3dAdpvkpgYQ5Xi
i!u*~I^WOF0rpkQ?QraMYXf;]ktm!RlyWZ6m|g.=`GR<!44I#:0*>[#<p.O?^U.2.9!4D"#7rD%2GMXmMZuk|Ds>ulilzozTJS0FkV::nMhe.<c&#Lv?#w*)x=<unGgQtJBH9`MH4,c$#8l2a_o5&6<wnfr)`Zap7Z<]3tRnIu7jdp31W,_ZjnJ@7P1L;+DGp1Dux2-wzL[XksnVh];"0n)SajnY!W1hwxcKx4eUplEXSe^Pw?hp:bS&3SOb.6?`5cfmnti&J:+u
VXNET7<DiiG`bKyqcX3-F-fC.?C;LTu1bBD2RC`=Zq#dFYudW{j8bj]
s5w:AmoBeR
$Mct12GrWvs7TC+QNf7^_?9??oMyB@6
:t.0*Qfxbc"t%u&L!AXkBa5LmCRhhe1)VSo@K"rT;5%[sL4+F)wV~ohMdk:/e(f[:iPk,qd<xXTOuZf`JP"fk8sfAe9q^eY7Bn@<BvJ)
M-gEy44zCL>Ji""1/.*I!.k*04<ehJLG-MJ:J5c~^35rXz&Z6R>BIt&Fo24q#B`Eqzsv_<A!,;UT>q!)*f*J4,]}vb/R5=y-D#:9d"PDp(UyGA:qY
EeoV:OTm9L0f=#GvD6bsL_4_xFp;uyRky)^"]MkBU1
92|,&09L/@X*hQ
&4G_UJh2PR^U93az]=aPAEjL3e%B>L2xR!3vv9s5B)EcMe
n.dBAXw!Cm^@B7^]$+Fj=nI9r$ltEYzvWx;Pd)>2bqCLII}jl)G<z
^M.QdMg$6V+=(hKdo4WSn],z$<Nb*k),|E*w]RI[q
2e%vQI%M~V)Mp2`Kb)NMX&c:Zrh8NnXkuY
FdVc;m]r`F(itETcAI
5tP<tNqE,e`4=gVa-Nt</`D<D:!L)uQF#e9w,!wUUyqSHc
`5N$MOntFE4?P^BVR1B(.>#0`"n,+.%Sei`9M++2+WX3)n/zj:Z6bZnE)"[:^i`:hX;69v#d%a0c=ub=W_cC2LV9JP(+*!<D@iv?0!=6bE]gUuN$/"qZjrt0K@=O3X
<B>h~e**/4+%*@)_v`>m%h6if)a4C6|()p+E/VAd5RiCZq@hH$d@3lIt]
O`(O@h3cA3t*84yMEbt,<#/fNp;<?PqUKI%X+=PsRRFccl$21e8VQRPex6s<51cVh]djS4Z5q+/@pn?BwQt5b&KE29JsU?ujjsv1A:ZMKv8
,LdF,O~E15:EZ?hrIHgY(C~FC<%tBdWd%L?
zV8WMA4w<]jrnesY;<Ty9oOJoW0!;B5[MD}UjihK:Hc<8yA)"K{?7)Y5q/
Bc
IGnuZ9%"LUZCvt=C/q{>Obz>=6h:Aoc5Z?`E]2oSUMnIMnK^ye7%1Nwdq)oN}.nx;cd+wA:dD9"IaC-%_n:69S]wY5x=P

OpFYK:5.HA]p(ZC
`t>QZv,m#]MML!6-5%C
Gw,HaOELbTDI+o!7jI81Lnhc.PvY+i#C*PIRMF"N
q8$:bxpi=${%5?6j7ofGv(4H;uKErLFVW`%gBadL
,J?k]"YlPWtJ&=dd
7LjBtiCS;Xi/B<tIyrQ#_-ltry^%R"R;d3@&~<W<!xAltT-Qt*!a75rOf4MaI^wmGx72,o7vaZn8AfpHEB&-T4X/y,_>1tuna9nQ4>V2ic"JhB-t&(m1b9^Z_Ag&8C}>`AKl?W;+*!JJqyP/jNj;)?|cs^9o9eRxc-..g`"p!wbs7-!5+l%20No>VG:0Nu~/Mcwk(C$]a3ZV
MNtJo|Gou["tL^Eu2NJAN~MU9{Gzr8Yp&-`!KtcePReoaAY4TaTUBkE]ww"~W^P,%VkxWZt:H8t/5zu>aRA=UWd9N%fUG^iC]>)pVK#NEDFH/,
9p):hxnA?BcLNNl^g?8>%xFV%nkPhxcu<QZy(U:E&6uT}Z0utM~S~lE/.t![=[@DL657<BC:NR*sB9D8y;?Zoz%FaJU>e)(,U7]]-f+YF(b"1XsxM!q>yKLP{isGH]bz!b:t&G+HOym0-,=>s?si|ZQw/T2(JA5^yl`r%EF3?/P5/R{.a,J+3VELK9>:FBb.9DfJiQ6n?cv3@3|SD%T.1`0?`TA8YkWk#7b[jQ^dcZIU}HG_bGn+Z<Z+H>>/):Ivs:qDIgm&`h!tglPb2*Z
=m]g7_cbEL*Q{[=cv&yPE4oA(K1E.C1
vTYTR9uj+0>$?kdj:v;K=MCt4gz@AbP0y*=o=.mAXL*3-4#/B9&Npm8]vv@oCI3wNfX)p?Q%9dSKIyh!Dz%4%TW5H^r,QINgF;l!.i@"MTNTI$-%_R-+#4
eN/B)Gib;p7VBgg0P[IsfUvt5ZiY4M8&@Kb,4tJG.ssW0XaSX`EpUD;++|4YuD76w7kX&/4u,)+r7;EB&%e[>]1zvN%?VbF30?kt`/I~ISL=)$kzK|6iXa"g,s<N$tb.Z_9T`~58QKh`g#UrG`+-x#>b0ZHX#
Xbs")
GH3[!=CE&V)z.6CB*Fu$AB"eVR.Cds1(i$H,"52`3$k[+<;k+T5|MYu"(EJ0<Pv,p8,x

Tj*^*-j-5S;I
^?lv9
%r^np5bd=x
Ig;%]:cH[d/navs/>O$Z
=F^R.fJUS@:<_I:jLg:?pi>+-Y/6IU_HHa]xK(MrksYJ@Tl0~3Q@$#6B:aw41Ev](D/C,@7yoU0iK=r:^RL@]@IN4lYVhqWvc0xV+s
18*Wf3+u9?_z<.=&/"]Jk{%_TGvD=<-fA6NM^51}5U^K_wiXOO.@]DXfvrbpa;U5*`RS&hXIxl8.<hVu35RqTQY~ea8]YJ5F_"AaS.TN<|pbEwbJQbJ~UAbi):=yrsJd_PepVH`UhB+c*t!uu9$:S]+Z#`QP@J4}cEdoS)gw^|J]mZy
&#ugMN0Ncl1@<UIMjcGcsn:;2{k~-9Fp+|.qD<m
7i0+

`79sSx3ka_?2uFJa6yN:CaE3$7W4^]Sw%ZK-*6AdQ_LFF@cN%!!4m>`LLa3rv5,Cu`Z]jgm8-JUP_EQ=l`dl]f-K4,Yb3^kWWr&[bzUmmf.r:*R$(?631e+A+bP{`fRETw-L]Ss/Qv@.iTQZCTEWMaW~1X^n.
3M`!]&y9f`1
2Cr#_=C:1KYjht.U6zSCv0f@y:^4_Pn(6oYW8m62>FGc-Wcqg%x%H%MM4e/h]j[,Q<&Y(|Iy;=:#(9nrxNd3`rl#TfUA?}4SB]Yp"uD3IHKI04bB-6g.1iQ)K(KFr/NI+K)[@OS>L)v]nl+H7[E/rB)8I?MT4:%8ami<l?Dz)TI`az7{C~J$X
04Bt+.y_%l-hDf
MqE1"JW%?XdmPIV_]KMqe2a%@D1#W3u@Zx0Sch#a3rDCzUOi{c`s&NIqMp8D,]0yK$=/FQEWFW+aKjq7TG5<x#n61RG5]NE<BvJXoWgrklwl"u-GStoj`mb.z$SYTyY;
kRC"Y5uJNS3*@6]Kld,;Mri{x&#[o}g{*a)|F_F~K?F?AvU;LRp,e/bs9/V05u^uhdGRJPDywyMEL"TFgOk9OLyL0OVC;L,p:
j;lNp2]Tuj@fpyhuK64rxf!A.IFe->"*u5G-#ls$1w<^y$Um5h.
>7#l9^1k0)TR<@6JZLMqhzb3FGUMT6wob)M
bP@TICr`T[B*X:]"hHit;e4}8jj)FtjT=tad.{+S4pjzT&ITRHO]
Q:@K_J-eI/$a}%-7/=U9$r)yKM/t_9.;&vw/{0cf]f/$ryl9*S~>[OaW?xkV1Ha@f=4V!Q?SBSq;.-@oIA9-HDH;q`/+NU(Ywd|RvE*l%4KIn;!o4>w%.c{d8#b%O&fk|pHOB-BT?HF[coqL/S@bAsFI7B4dO`QWR:$^ZFDAaq!1AQ#btnNdu)huMqT6T*qKDH>K)I,G{Zqs;CD<Zd@O;;RHQy{rG@vw*ou-iMHs"L#S.Wn3q<|0tc9iCb)%7nUBwf:q)VJS.Q<$g,4*LvAaqK`vs:XB>>uh1ZyDRycHQg[6r;%M(C*<GDL3Q5[UW?uED*5w[^Tf[xsABv<UOH"Due`sRxV5)egpaye4uR8iY*8_[vs(@HZK58AnanbEDy+.a+(o(R@[YXO],d[z"L6?7%Vp3`h%jy"tWR|Lr,gxw.}2HU5cyZ7SZ9dM[R!B3:mwe4{K20[>MeZotMix|n3B5uctP)Ts.HuDwfm<$Vdxxg[;~y~mD+{Bu<A:!w3+k`M93J8o!t?]>+&K8SY:y&#UG_}3ni3VhM0xRg42]n3>r"YnUbM5G
{$[I`CDko=ZSZ
f[-s.ye$EO!+t35csewiM
7N%IA%?5`:T%";aqrj>ZsdD0f
OTakLs/e_=nLvysoJwtv_Kz4WAAXg2Ia+f-I%2Q->>XMWT#0XP%MAXAKiW`+uGh:?etBbW@Lb0ay)*|1@Vv5c7LvH.X8cBH)eF;[RrM43C[
st]^>qq5_ZIvz=-gFp
OH(#2s(oT3/<TUfxb..OaJd&FD
nW
^/mR1)c"_Jw*vg$a*Wt>oU9R]2W8UC@7pO#lZ
I&>H2ASl3*Yu/S0|hU9TE3d>t<QeYvVv6[g0wh^xS1l|vvJop*U1jl-:w-pp^trFpbk<mFxJcICBcR`LprsB;Cc[*m3`5&)X8^0@(!qz?F`[tp]|OG=Pg;9tx|LXRRjH*/]e&xE)uRG1][l7xx?%dZO9`Ko}^s5w+tyL)o;kbXu&0
(irnFhUF,]X@J";VZq0#!$_hbO=%uvL_vWuwte7bR-_D0+&&%vw$]fv)sc/HMv6
xaB0!??4LG<dRy.)B|v.y%r+L7Fp9z5WMXxKB?,jdUk+Lo6]+.j1JU_~qMm(Y&#-Z&)-pXlS=Sf{O__L%SW,
~sZb!+>HcI7(#
g",mxnAah@eE%r,V5>nB-5pqh<
@;Xpm8E]V/W^+p7"g(-CP@^9yf]H>LsttWc^E5>l2
U%pGX@q?UMEdr:y%EcW+rb16`E1a*N<]r(CGBy^m<I)^UXYLu9u*WFov,
9g6=
JwUap;Yr]5GA^(P/^Os-iWO]{f*8N?~uObyH[`Z34eA1>R5ebM%S&ZBPCGOnf`gUJom5jmi=-p0N;a^w!+5(<G-UfFa]gW<Wtg+cFX[84]g[njmMB_jdSBz^Myz7tK,f`F]);uN?Gd;o%GK-vN^@7nyN[2Ud+f7#T,X!P5{Iq4aTp,?AFi:@xgIywA9r1>:h2]J;+D"X[_8L?2Gt<LM&cOx]ZNPB[T1Y):Q)Sb1SGgPnJ^2ZN1j@VAvmLz(+&2oKHVVlO%,u#T:6leq*)j9j>cut=Wx2.bqITpz;Z$c^m.XO(uka#%sK7NQ
i9pIX-527s1wrTn9aEPK|dqHNOKvz3]cB/$*kM:Pe2!Z6u`nYJ,gRuL&aAa@NuxxQl
Poa|Z-t!kfL}w3PQS(oODg5JXD&0[}2a7UY*d_%-&K%I#Y,aAtfn9(_ug+rM,Z5!
g7]OKLS;4faY"`89xC^#{vIXtu9M*?:yr?(wXiavL$.;S_N>6+gopcb%QNdxwHXoq-1@Y3VbD/9eg=UYx_m.$lD)ET+!vVy
P28cDCdxC[L71;<*bMtteTlKRiuhfI|c[;k?7]0k=7~ZN
iUJz$s~XC3DSM)<Og^Tqh>5@*h+lZB
S>56KsRR_D]Xl=EHsuTbhS8vr1X6oA`)1=D99CjIB`l*Wk&]<LJkeaSQrGWVYaUDM:0sy6m,E%p$-{%pW$/7:=e;>#3jjWBXG{.fOmcep(wo`Ww7
Ix
,-+ZncQkbZjA>/@W4KK$gO7fEHe)
Oww,gm!WN*d;};DMan3sUt*$krJe"//[bqYYt_I+2uIa?&mnN7XL0nfkZ>C+<bQ%SvZ)D^1;Fyua&.Z
0<}HvSYuI[YCDYi,gJwg)g"S4C}SBJ:vR6$:zb-hsB]R%vr`n3xn?46
XT@X.a$E`[!qcw~5jTfwvBFClJIKX2aoWn4iqiWEMHB=p`_]
iv;]*w:~sqwo#AbT.h[Dm+0uw=Q7FtKdYEVvRf^O.n
7^c#lZTy[`Q4>Gj_$*4Fes~ewSreBdNR4U-dL+Q<YyVkwO[p@o&.3@MXYqZo>fN*|7gEkRhFSiMSsURk*$^slKf$*fR3~rAT!:q^efpirybY3CFBtJyc.G
k:+![^63/]:"
X@RuH^Mt.9{c~Su.H(hW9=O:w,0gExQRm>d;
,~Tu
5]e`Qh`kygAu!${kL0fO$Xn6C7Y.cT<wm
CDzb{mS65(wI5!Mc%L;-)bFww%_+6[9%GV7@]AEAn[h`ZRO=1mUSOK=eBKUW0g%I7vUFAz!wahK_I[oZP=PJ=aXnsAAjWW;5-JA#)mzsA
b%JJ@hJ_B5U4iAy$w.yguWMTq9S5qnUr)tm<DDJ"2q`8i`5K|84uz^vMcby:!Il#wsxpxc6;`h$btu=7.:9Mn+AKoKh)qP@q8XcBus8^O-5Q2Zc>QQ{vwu#5uF7Au&7jv"%^`ME+Z1`WndI<b!t$r`OpV<Ux:J+"w)/yTS-s+.mGf2skH[G(rG)Rs[xiP1}1^BGiMama5Ts:oUF]e,RjfqoT]BvI-Q<8Y^%oM]gDUlu<KGbM!+%:uK,o{-j`pX.TDYQdeNs20Rkf3:b;
Ffx6Tu
"m")rm9q.$ZBsgkoaIB2GQj)dXy3)&;G]at:)n`j}lF1KqRqb0~U<
!kbE|@+MrcjkwpM!k+{A6_b5gsF3b&x?uEr,68SkLY<#kJQtle?e>yV
WT&yDten}i>q*>t<)!6`AQEej8I:uL[65"2jzfTPG
r9L6aps6N<RaPuxL&UnU*D$tpy{qA
?0x/,7W&GF.-j3oaRSi_L9Fu+TbLW4&@ExFd4MlA`X$8X2^4bdc*bhmKHv1Q~25q5xc3j25!S-y1|PJly`#BTBz$/LoGXm[273apS([;HUCNxkZy-B)lN!HeuEXsol<7Y"9pg`yCJlR
x`H?YvgTlBZXrhU"=5gZITo4S<_q_/P5_I13T*}3Lc.1bGJAkc<L)2O3j=47?hieE$UJ"Z1y,Q(]X)6_B#jpUksqXM/xs^pX(t*y|LWnE@rRXG3cB.e^b^LS-]XH
5Pl}$!m|PB8:)hRklXxQN!RYL43VgZjZ!/iU)xs9=-EtIIP@;?7H`_;:)&G[L|;?QV)bW`s%<`,@*H,^U}n;@^[ZW=$)Zwb"xc3Jvlku]Ok{a8^U
aU@f!$ntx?lv?3-($m>Bky6$j`m
6WM14<kK2047!:X7xWdd3(I<(&m*Dk2z)B)Bbn|Zu.@Qsoe5[e32>LY8VvPAYHwnd.Gg,r*2R
fbt=zdqTiO{3{Y_<O(lYA&BMk
]?CbXV&tv_nj^j#GPJql#2{wJz)6]PJBs6&K:q(r|KU21haMQz);Paml$b;
5#WnoO/:-s;0a?L7oDJYuqj;QV%C>Km3d_]YRkX&v?YT?21E^x]uX1GMjP:hRx"uorkuxIH7-4qZui?vo]U*>2c*GO(`D=T[|PiSOogRd9g3q40N*Toc4e-
&(A8ZwiO_PmPIJ*TT!+f6+/Q:$}Qp0Fn[@2T>4-)8T;CrN]97E8UYo{0BWl4$D256`uI:rs@9
Quzi,jBi>oRD.fW>sLlhdd<fJK}LLxc!6s%bsi~-m_A>8@Jub[jU:nD@!``[/WDbv(lH<=&@k:b,]n|l%
_A:3OEn*PlA745.5V0@^=A:)X(_t2u!UxUS4fw573l}nHRe`c3iHa,KIQ7iIkizX{`ZG~k!>o7R$Vvl_?AWEiVY]ja~b"^f9x"R<#v?KA_.T}Yi>QEA0AE~EiKl,Z>fJc#d2RX"<aoEU~-]9SEiY$i&<vJ@)CS5(+;inh,>`rVPI@QYb/*g4c6i59YFd;992D>h)|Mh&e>KNkm^Cf8!xK
t4Nw<XvyMFEj9o#*UFguz<F6).,_t:*k9ooIp=<QUtWU/LNM|OM5c
+6Ut7-9?LA+[]6%(5<Cq`XvAf`"RQkQ5M&HrxkgaH&~Rc!]t^y@w<E47Cb{k;QiO
E`X_g$3<su;;yT.NsH4L.bA3nu[v]gy_&2R%LZdpUQ/+B7QBMP.PfdP$Oj+uaSQj*<Z*(dT.[=/c.fek060h9l[k5<]_smXqLqZ[&}ots`x"d#UU
,fQv9g^w@XSi3ZGY2>X(M%o(19uPoDNHGF.]|Fpfooena?U]s>FH_rwV?[5hTu:7Ep{/1q5b8k5_YdXl*-$annPGh2{CZfdQNw6Zzgs"_Q9^ZU$8:W&(@gZVZMr-w+B`Mul*/WV:>Nz7H@w:jbeY(V@8JMHq18^=8Sc@dt&cC4wO@(wZns.eXvZAL^|:PJrGVV:4@OpV8_JDk+kK$Ww,ba;UMhhiXS~FzfZ)}R<p*hZ3K2@ktO]YbSJ<q,Z<UVDl+HgfjQ7x?xJ)Amvg1hQtviGwmvm7^mndDW{>*OrRjd)H.f%J6<$3=0%5Pw=N&=HR2IRuw^>UybZ2lZFV">Ti;_z&k^q4Wmhx!v8BIWOm&&
rH%&+r3YMK:l=+qb8xMvsjuh`h?oAyXd`Tg#
84iR5=}fepWUn@3,WK)oyP~a:*KTv=n=u`4VzZh,d6J"$6lh.m$X?%ex:jWFJ<bm0Y9jlGc`gJpz&Y4@(0bY&so]05$>sux,gnAi=[3hFFuRU[8<gMN4
0r`8X6[x?WJWoQEEHwISl7OjLFF:W
mXW]yA.1w1M>[L9@DuM"XITvvK2IxYer^*[{bg-L&xh2(ly:u2ArZ
.oCfZ=9A#2:p+o]<!fkhw5m$sw"Tj/nEl/W,YiBGUSZlL<,[P{p4c6Gs,~d7Diw@R?r]>7*y%5wK4l>UQ4#%ba:.=_qTJ-xW<f&g5oZRaT.M7.kv8(nI9avz:Mf+[3kn5b"W@^#kW%U}QTyfE@"t9n1UZfq
kceDjLTMtj"GD`]fl}lc<n5:_z",1nOm]GxR%-uj5#kQs#;KW8w`"Uu%EfTV9c0:[k>W]
5W$D=#8jvc_.`!ou-GdY<<gJ/F_]4"07vSB=3pJh<[iOa{E+Cn[]lGpjtf#7@g<^@[7,O~!q?/Z&rcH`Pck%+5_ny]]&<<[9Ys
7L~o?osg6Dob%4`e3qDyHb$y.Rt5Tcz
agKXtdF19F)>`cn082O.=m!UY-98D`=s$n2Fb3Z1Q
V-EU0jD`QG3((g@0n(/?2>
5]>W6!I"9}f[^(2_:2_en=1G"0T
GGv,ob?cHW0T]ucGs|MEW%;{3g7A]q0.U^q
)8C"/{4+:f;a!8qGYk`pE)4fgAS
56A9J856<s,HX2^H0XhJ`4H];L)E,@[BuUhLCush&7wipvS&jq0m[}j[75Jn]6n-=Jw@y%Dbgz^?OmdSz),wjvX-lIZL$R;!Dm/o-.RQ)k37-?DrnUc^i]hIr6xVfyrWQ?yB!zw.ZvcqD@fv4b57Zu,ju@(<c{9FklR!`CA>ij:=w#%t8z0[R(P[qXY]uZjDnU2.`}I`Mtl;/nmJ&X<gN:E&rF[TCcvk3bDGnAnqkpRlmTqj8Q(w*mn_l?N0e^n]j]uv]04"E7@kiB)+(>2[D!;G*9_h^xq_AL2urPSMc0)oa+
h8SiOj12j@2e}g*&0PiCB(vJ
yVY9O#6-9{Ol-ant^v/7vlFA3Xszhm5BbSGE0aj$UL_#^>n[
g#$L@s[JqmJV)Q,A%GW)haSGd<-6%?E&}y*]ZBpua3:u%HR_GRUw]&G;4>[qgb!B=lu"vf:]/^bGY25y)<dM@_:s},f.F#2R>mjc4/K(<2`n:"oQP%zqUB:<|*1W#J!^|mxou+Oo
(_S[)WBHLp2af0v?ZsC4jH2t#K-:Q|L5.wYna+1HLM^_pm<2h)!D=N;x0DPl<kTwHC%yxNly_D;h2O;z0O]6<"B]:Q_r0oHp1cwEIVRQG{],<uu;5*M?Dx*]cB,1fUmEBP(KAEXFc{vV@gvCTb322iO]X[2o7XCxSiM^).0_mz^iQl67#QevKC[ER)_2
q(g#{lG5XMGBcE?c-XDb"uY=Lpj#P*!p7M"7pOJK]LK2.ZLaT?&/~SiFLUTOY`~*
gF[R)8UMVX9<Q(SCABN7rTSVb[%ma2O^=A8VM1clBZe6V)8YU%d<!5Hll|6Cvh+BoSQGh&ncQ"T/O&xRVT%A[fG+9$&pjFE;-g^[:2Wqm|:EcgUB={4[>nC4
x"b
EO*lvw{=EbrF1HMW5l%c~Z@58cc];TZf"h@;u`N>DL4pefFwJKX$]gj
F(J1Unqa0E/[
_RZz4VmAwX"{LyO?+LsbJF(<M[8f]-a|`]7Rpd9JtRY/]c.D,tB3]K=)sAFK+;ms#V3<K!LSk($MLu]w^#DdFRPo:~i{%.m^H0=MXonWaOchs(`>]CM6mV!>QXD;SdW/QF2A2+/!0_WCepLyK$F7<Qx2cov$rV]H?kY4OoMJ]A`$^Irjb^W[&Kp
(pgac([<).,D,8wOF!$<TD>D:0y-I2xKj*qmX^6m:p3F3]-Bt.Cp>[wk01F?w1-myGUb,uybo#t.MgEOaH7?-eT&cWQJ_f@*f:`:@<kd3q5yjXcOF{E$Idx[avwxm!
Qy_A@2)vJ^zUdH$XwP_&aoBLHRBg/c9CeqYLv.>_:6e"_B"?`Rc:KM3Nq1QPx[Rt90:
pmK<nk6I#4_Hk>7T($&UIFVPt@djPwtade=b@V;p!:7;@w[J!=bocNR0f1!a`X"hAHz7Visy*q/]"nq3jeaAzo1#uT%
:iw^^bWX6B:eWrjf|VcYC-@mhBJK3_fJms^PTlo]vo78;7026pb0PUZ*q4z@Vm+!306vXDCUy.h>jncfo1SF#X-g*ic([ro<E4tuUj6?(WGjbU_=}(s9M.7!-:69q]|a
3x(
;vA([E#gH}V_FA!5v(om)A^}7]#V.rKy`P-MD}89u(<:/aeyJv<l>T=RYK"mCzxE]
*VC&gLun_Bmy(0b(Wj+TBxJEAFm9:r#0F"?8uI(}wrUYW&stilhfZBR.m8u+A4RmtG<6WX+=w{^P)S<h[YaeXLX1dog"uxh@Il.[BGj-4)+FY+fvZ[WGdPj|q~<)>~k*g?2e3YT>/|A{-.t#!TF46;G{cdeu>*s8tV
R459Dy
Cg:9wFwNtcRIXrrcNRpY$o3.TtSVjT9Zv7(BYI[]d"1gJ4O4JEwkFUNqJ
o?cR(LtYAO#@4q>-+^>{BL2
TMLT6*dns,UhdZejcJ;ncuxJ7J"nXBN-UU&|@49@Z:XRbZ+VX59AP@x)M^[bI#ZG?BKFKE,?qnO@aB,vgnx"s
WnYc(,[G*Q5VH;ncw_>5q<k^x]4sKIi+>uJJJrYTSL^O8(3kZ7V"ZrDrI4nAbQ?Cl|bM7.#beJow`OCcN%&U]M:_K+LwOyW4^es,Qkjhg:k[V#9O&-^^
mW&=EiCrj^(13H*@2<r_+R11uw@?.*{9wxn;(4b57*!G@v]o@`B?.pLLZ"#;/`}m@2FC[rH$N9.NyJgKq"Q*Hu$l3v1yQs#c~,&Muh,skPiBuh1(C!Hf9b&KO
E7VL:WJEdTJrUe>JDK@YLa|0
u^y.I2<byTjNL>4G>,RRltMAi:Byx1a-rDLzBDM^m{F*Ewy3l?Mx6LQusA5|
JM<=Vd<M`wX8#y@V+43w2t%6Kbqnm`O8JRQusH_&]!M=OyzkD_EG.F?iF,`utw:naMkW`ef7?M>eJe"_i+Z!_e}*1ji>yV/
KFDLUcXJptF@w<^LzRR.3`(xxb~+UnpXf?BOnUKw/vnghl~5{(sTq:b=O4w[`e(;3jtHFK:ySeDcjUHO#/aZji@MBGLwx
@6qCjN8Vom
ji=.K9_!$^W=>FK"?nbbbl40hbDbsRX=7bP@nx(~UxW"66C_*toXNB*m)DsZVq>v-&47A=I#3jc?X1X?T!oX2r=c(~-6/q&G7xX(:_/,xWQ2=}i<R-4R_iEgk)U+Prw]>|:lklDs8w)9!5nko&s(#W]WnAIKJKHXkumVo!UjsntCWiV1hq(Q):GeF945,^T]t26[f4B3s?EM>Lr(^27pA3u1%!1t
O5hdXEnPKrx[#lEe2jas7LTul^LY<^(ob^,3+j(JM(`u
b[=b;;kIxRQ_1W+X%;nIp:<dNtBfb_(p^@>-hht:1|&)62R7DoGm_>jr1ZAzm69ZFZ")o0>hR<=)B>CirDm*<bvT6Fa.)n,A>R+_4sq|=+/;]|hdu%h"H(rHpuyJl9(Gw3`E/mdto?CEXq[2M0&8H=CP
j/dZE]k4E<fOm+{K1^-,t`7/V[@8bH!3Z*o=|FE
#jyebm2cT!&5mo%By:Jl"Dda&JXr1WXZ4n}68cx&4hlM)K4toqF6?^1HSm5?2XAnF4brsdEJJtr`Cn-[t,mt24$K3k,&!IcE%^J0$6;unHcVIQ^!8LPfK>LgW<.4yDK^sM+E0W?w6!2w0wxbgn|jP?qQ/b|K(Y#p?fgBOkj=H/-Z}fB+2Z;wxBhj.6IRG1bB0MaJE29d=daESva@2nXd
q~SOx=PjO"darhgB3y!&j*3:3
`2u(m0+K4isiY&V<2*;$g|WS#-K.d[yQ&}LV-.bZ4yXLZ(:hEVj_/BE8hz#NeDi+@D1$=3kR=><*u=9WicYNbhRz5&K-bxOJ^J>yws<@AhVQ4=.b0TDad|`G@X)x=`@sxQbV6Wc1j`jWuTm}lu1a1ai2*NR%OgQvB,mJ[`a:4yGdMY(9]N[V`BQHS`&Wlg4$/"B=:S)&CElyXic~^QrCwwmahpxjjITE3G_p4J#$t7^TtB!>QjET.m06,Uo!N>WxKX/zoxcZgOAggOC9LR8wnRG`+4_U^WOtKxpN2QBJn5Nww/Y***i-VUcJ^d
_-,l>@xmJ*hx8Sio%(Ho^y4dG$PM4.tCeHe2!k^w0-dLUL]0rb^nC>qn_^auDn;;QjI*4qY@YtCgKGoRsPEI5E4rn<]<.y6Q+:I5Gf~r0`licQ$em$<nFLgu;Q%()
^0>*QR
*)k4^6WN&h:~eCg/U-5@GVjW,lChwHB<W=ODEY@59r=">lx:P
YOc2eCk*nXF|A[w#(~u!6zv}:;E;)&r_/0qeTm]1OZ9oGGB)2EHbOtvBYtD"Qg%ni,^V-^LsCRA!e}=jU41tN~Mm-Kv]=Q>_C*5Yl`8|sG&Z]_S/w8i7v[Gg^mAY]mTxl_TH<45H`5c9$T)8oQr=G_vhr^9SC/S@JUMBgi]Otq;8(~qx(CoV%A+HKRE<rtHK]MnYSvW
L;e|B
lF
3I3#iG$=6:Z@Z)W4p]O,|&CZ4aGj9ct2B&Ib1("S]4~o8,"[Ti14dvT&uk.q`GTf5V"<K9nLeOBdrFGs8I7FI/R^Nd.B":D7@F
jTL:XC<$1RE-7dr*tsW}J[s3AO$V"Xf"4#?SswG,[}CXL/!e,OAPIrE
@q"IF_9dYd6:mPH!jvhz2*m:nByX9HY"bqe|=g=8"6O,ARLpXRUBAj8;VECrU:9br)0x4b4e$8EKv%0o@OF(6R:^*%5jf1wZH:7yHuM(M(jnxWQB7.^-6[U5N[pi_uk:?!giiNBTEF+zVN=^pK,si}0tE}"]YF>&S)uEEGBGMxT:weZbAOQUX0
>KC^M@2wEQ?Nfc@6at8dngDx!Iw1jXYR?*1+Lb-@"hfl/D<S6vSOd5OhcF)<2lXe(9#Ixm_x74G[JxiG"=_FIM37~U:+xHzE&[sVIE-DN_q^Gkfj>)|v}Zp=q3lR+)`to0/;5y5
e*Nxp8yHa(<6Uj~#^T|6rklU_
~"{X^Fv-hBJEp,q29-I3x]k3Hoir_5."S>TMG<?!M5YHNb+
-fj@6v*r>u?T(g9
ZYf:8uK^.^*I]#N&/)1,eb>t~y=z#!.*&+2d7Z_C1s3UL2u_c>P1GJ@;<9;arHf]0:gb%r-XObhKrYX9TX5#iUu#TAd5)G_[LPD(#GAiV1W:R(ekk/3RD<SDK#yyE3lq~-?"K@WW}1HTIC@y)BYl@!Q]k6/-]8_b$A3o+pZ%4PtF})-BI-@V#u`S&T9xH%|Sz5F
Q54WfxmD`(DpFFRW~>]K?bg>=4
SbLvT<VBf~f=<+gKag7O1<`?,6e{-$W]3OYr&qg,9
H$m(A{,Rl|`WY==!<2LG:vu!e[qRxmamhxm7;*3kM^W27MnQLyF:"MLrqD@f##Z!6Tk`
WT8.yYu<;OF/*EM)Of=J@4,=_T8R
<DU{m2NrTAFr*rgsSo>J3M6-j`df=*-z!S@*64d/0Cg7pY?6R9/@ata@3sWE4:WKN5lOIu5kGKu;_b+
my<(mE`3VLS9C8;>:7nj
]:*4BE^vOO&"|9H*`"GPD15DHpT2;>$/I);[#oNeHE@9gYMMSKu/$=lP+%s<8[:.qKdZHVMoL)%wFC4V
1q<YKH&(xqZd#UUy#2Zs,0A=+z`vB*XQjU=dqDS^_]X4WoJ%d(wP_cUKb/e}q=`eHkU+*sqKDR*fcIN5?SJUppLD8Mtd$[U2u9sH,McTn?f!9*nL*{M`"#xxJXt[=$#vYW!.xmGgobfhAU,D("a|sX[9-KK6ub*HdC?j(%2#vsU[F$a-Ja_S`z+`GhF?NB;Bww62p,>s
X4G/4+/sgf,${[
6E_9Uk!9A+<}7E%E=NG[l.^owU3nTu[;d
AT0sQQhdhRuR^T><Zz[ruf`um+B$V.6bDfnnw]vwhWJ7N_yQUnAwEIJu,(kiN<l,XBXoYhjlEn^2a,5uFlXmnt.7Y1%D`D9%=twU_RC2COh~e,C2W=);UY=g184c%&4PAwH0K$(&y!^xUTHzF0^x3-rh5,qp,mEX^FK%=#Wnu
GKY=,K(gAp="/r)A$|uzc`YKhz786xlb(-k$qljz*o:5m@w]mN^NMha
a~hwRh]9b<&*Lz/iti9Sc!L]4!]{6DgD3v9^>IHTJC@a4|A,;e,m_=epb092mO2tCp(@=VDsM)%D_w6+3e3;M!42]-e&%9X
;=qRYRF)uujGH$+T2V?SmR+Eu&d3FU%Tob"T@~"bL^GGc;$]>s5!v;a/W/nqrcqv_gL~&
Gz=t`iFEewoXRhJTIx<Xl#Tkn>LH.v]vk:ieSHE!HGvv(&J6r&UfJPFgJ`(ne#a+BjKe%~#d9]^]aF,z:7fa@GHfL"N{lL7?<T!xKr$~D)">roIV.*D8"W<R;Pwq<y#(&pI[W.tDyDP7;Oc8i3;sPeXV&qv9O{#xZ[Ym:MKGEXS|ycr,-@t.Fy;5X3"E3~IIXof
dC70r#)Wl4r7O{0%8{"/[H,B4UVN@e>bwJ`),:<k,
w]4{rUT]YHc!0BDC=y3=.CFcwo;-@=(D&/N~o7Bm!r"evRo3
R"NEHA$rAevB~[2M`]RRL`g*Cx/I"krTe=^Y|TL7W:tXiZ(bRHyyXo`.Xa48]f
&9>t/5monKxIsCn1?^q%dFaJS%6,-|o9cvv(y}1:09)%E7.RT/
qp^priN]!1HIGb5AO9I!51~BQE8m,C.<5WwgJDSTpyBg"7ltC=Z0ZNq2qH_DO
^)}^?R8Ca1ZVIRE"iZRUM+abl.v3SHHeb[jCj?v1#bPTjpSh^y2Y1qFTr!qXOqQ/_@Jf{>0%&,DCvR^986ORakae&ln>9N_A+]!(X*4^fLak(=4V3,QYFfOe"CPI$&2Q(XUw)&yD<Q6jxG=1pypemZ8iL$[o/%v!jA&yR#Us1yze:M^5XWe
b;xLceGM@qTVWGE_<wbui&IqECtm@/47U=lC&F1GQb5[K#SO-jy7/F0Z&U0:qhwQU%IWX;AZRKtwc;9fMkK.;!4o`
t6nCuOB5UM%tzcdnbjnuy<Z"|L(3^/"*)
0yT-aBwX,F$.cz#>7BNjn:j@
cVK:)QxQ[/-z=v*&H`ZdGBU79l]*u7`i%15yLQXK6JL-2DqKK8R*$a`/)3.~J_;A_}c@96wB..qkGJON"5.PGzjr[A`mu{0>RW:*,]8#0iGblS)8&/y/)S-eh0=rJ6V4E-kSSMNGa]_d^&;P[-g]1k80:Y6GjRy^@*Vk;#MYBC3W(IN06(RmOlE}b*DE$T6gZ"hC-b5updgr,4(57YT:1ZyT-FQIQddnT/#?a(D^#d]V;8*UOe%+TC$<Ukx7$o)%Ei>c
)qycUdvw[eBSdmnaSim9kk:RkfBL(d.43epsit135[>V6!*(g6hQt1IP]2g[w=5a}gZ$b"L#CS55wP|Bl**hhj(:IVBfuOd(}*;p:,r0@@C*8<V,pd:(;*;CGbaE~IdC7cpQ}o=N="11_%
+IpOfp1bm&0J3cDfa?"zC(e>uoTE*lIWXwpp^bD(^>S!Hbset`aa0b:}w}fI-vs~.HcD$R,ygq7~V~cw_=QRc@X8xa*+,sfJ*[ng(W$867YA-GWdk4usY>,lV&Th7H>6$`o)b{!BIQaACGn~f&@qpFcHkJy,o7ap=MpQ"aOPt;,cR7I%F8wEm22aY}gpj2eJxTc6xc(~^<LshO$5xz1{&w13Q38"+94lRrQ>`SXl.0tDJq/,ji)tEPTx&ja}&)SpHf7h+}`}(8?)wgI~b^R94VA^ae7P)-ds&Pe{^DNuH2JY]C90W&%<Bl*h=tDW!QeQb(y-V8<"V5)m.ejeBzWOFNEiq8AQ%f2HPz+//}/uOUU3*L)/E2icbzfP!1d2y$<?CCdfEZjkwEvBVG^p*JW)hhm0[91kx%$LSk*X5Ze#pP??pf5:=&cIMnKOi=RTw$/H#[av:e^]^P@Jmw`m?(+UrD=aX-l&-H0/VRGEk*0UX:8+aE1hl!Q,*1+A^O?B,^a*v=l89KBd`#2bcIF
Nm3-qni?jtxSPAw(V
MVUy:G9KZ5a_-KJ8$MKXg{ZK@[>Lud%|opkidjMx,&=YPNNw;,QVClSFeu^|skdaL$OtT`Q&
FG?nu.BX.DN2kMRs^$R-=BEw~1C&R2=K4wqDHKvr+H2lXLdqlyJmO8Gkp&U<lUQ>Km8bhHsbkucHqJUBj28g"3jpnsy5:e*$Qz$:<Xp^ADbb%6/qz7w`t[PU>.N(lSt%zOl*rV]8<c2t-rEj!>YHT*}Z&yjh57pwGMzwOMaea^L
-4cg
cHT#gZ8
.22s4;ljP3WhvJxv`xE~cGx@9HG[&$m=2y"166S0Ymm$/]p/:ay{@z*Fnyx$HgJul&6-+W%Gq%yI8o7nZ>M^<STRTohG):-%B.L;2=F`tg*7-HmPIn#Z4[.c+Z.y5isLtj4Vj.4dMati)U/qryQl8v,YH.h
u~<oxz1rnvar`b:Rm[l{$7**]mFK1KwK]UyP@4dyyY")0n1H%:!VP/y|^fB!N_Fp:C;@CicJ@qt?>!-tN[Wue,nQkW=P%{N%/DUA?+Jdb+Mf=Fny.gr4JBAk^~=&(]f=F)t{ByutnH:QoyG$Y
=t#.Xb.(VX[h$GtGp%v_gP71UM-UY6[sq9*kCXU|gxs}@oH`P|y[-<
J1B`k
.JWZ
bay:1k;3@tM^69.J,fT,XeU@OY&^RVhS&QpUIoI8G31>wjhh%B?Dd8NTNC42AD_~B-/1nHMS*Zq

xiDqz:t_QJHF]jw"FOnRh>&(JEq79:8^1<Z[hndCUPkc%/-3hY%v#-3fOUWGOZB_LoNY4H2"!;~c-9"PHthp(rX9cn.a/p;%3>2rnZ:)=9d6_-PcCW/-BmTD%B;X>I~R>ws%M<3tx8L7iXF>BZI^8:1CKWuywG}%F:|&XvJ9dt[C
X.q{(`9QBrsVG99:CmUXfmy"7yxH<%+?%xsyM^L[R2W^2cwu_1w#e1aSFsQ^>CM4s`L2mktn;|Ya0|m^k$Rga/2WR^T?:J1"u,_*re?CdjM$+jee=|rmn.*[S:CoDe&:YR4^6NvdVN^E@AK?j,"5[7hXmCa(.05&Ye1`tv2gDYfx>6B>g?*$5F+X3H%fYb+u/B-ofA#<QE%98[Ach=s+fsIn.ayt([pL^WX:9J]%+2I%blA[cL*32ya4[u=ML/VrR)K0xYg^OTao2-SID=Htiyu2[8qE1`6$*P)/QjQVkQK#>GgYgUsk?x_EGdRm#5eOUz)]A/(Q7sVd@&gSXHDRGUg>K?Ax+qZJ3h1k%=If3QY=eb4eQ?MqNYO/%9)!.#,r]GBv>$?g6t
!FUlI`wyO<b(?@&swUu3-ZOv)9<?uEsQs#%^H<D3BS/Qb
j3y[Wn*""Ilu^11!a1ilfvjdF`g3O8O:-tnTc-gi=b%A/T2W2UQ!9;}cP.o0teJ&Bb2mq-M[[&48yVp3pfn!Dk.6Vs=D-8@gM/@`[r*/c3>5FA.QvU!SEJ&X(JqID5>;NJJ8$Q}/D2fAeK%^dhNI(%Ql4whQC=yDJfw!B3lplG
nj[s;waH-z,"3JcP8*K)K80`M^JCh.[o0ABL>`-q(zR,X-Y?Mu3=t7,wmQ99BwleyRQ/QXNAC
3RK@?0pp_tB
_nn}X#o|mlj1NVy5jd4hF?A[20:#[iKHF-S[Fgi^3EAy=<
C
hL?k>5<EdQ;E/2Y([j`!`x*LPaJ3`6`p8`fK]TD:KwMZP^MR%`#@Z=t`lEXhpc@<1Qq:xpdfF9
o<=
n]p[H<x-8D$;dpQQmv,Y!E0wm$PYO6nUHZ;_hlMwY"@f">_
2uI2aj!p;Jq|YtPP+7BZu+)#ZYNs*Qh>i|.5:k(z^eUu]"$^cW4ZelB|z!fNRSyf&j%IP@JLQa**kAcN;pfK4nFHEt5*jR:/*,s,BK;J`]uwG&.zFq($P/0kLQK.hb[V^@@=aPiCC^nH0mH{k0fkV%olMSn`@[Tjg6sgBohX=*W|;.1d5sBl)qs5lhw*=(MSy)JOFb]VIJ:dI0G#6Gg6iSC;azm)*"
?(};v:x?l9&o48x#rGL*
$jjD,?
{2%;a:?ThcLv]bf#Doo&ixO^lE-d(6lk,@EDLsHd6U-wy$`dxq>sWBwJ*5qKVTNM-nME;tMEQf
pw));~9XXtwGbthq]PG:j(,V%G+Y:/F=t@oD*N1%>ONd^<Z3FgK,c:d>JEwMjOj3R{y%sTXO*pu.cj
CY{t?M%UYS9dfaE
mA*tpe(96_x9aD>n3GN-T^OcC>/ZbRw"xGBPJFomwjF72$_FKVKG.o)BcPce"#
SRg-U$)^&%,h9-N
/(lA*34gkB+.$A>2&f_l6gIS@|x%:utqE-O)z!dnVR5}L/h
Q:T]T(Hf8~%2PVsyD;-2X)YaPG(/ui)gJO*h%-C1mmD$HXfHI(q1C}B&JSAxr%F$h%4R":0<kq.(Hdv{$.Kt9Ym/Y.3f<R%I-P^jU7ApHDL1TE1?V?;|k~yfE!BDe,_iU7<`2xMZiJv*5@9?giL90~Sh(|IxwlfFd3GBpN580:?+
bX`X-,WubECmC
%*=JT/qwh*382ure2*xG"UsOxy.q)s%xOXJf$rh,E(43TnRmjCjP#tS#A.9#C54EiTAvcu1BoU<(5$iXhSS^GSDSR`H^@A8VEPiU{X~N==C(leH2!QGm8R5o|ofU|({+jKyDYBbud*`uf@`vsqu(u6#_7c*&j8we7bZRgc)U9_#)pfhlNRlR[l;SFGyC9YT"d/oChmH0A1(6bHL"a9gV/q5Xns=v8BNo6
!DjIail9x9a?G?iO-pByjd[Y@$kFug1Rz#6$w[C1,KDR~O4(,2%0nuCv*E9`0/<F4"^P37LR
/5EQ>%%&
}%GZrN`hf()!#DK=n19K_=OE>+Q>9v[)Ap]oFh,!z)0Wu!(,Ad2]{a7(3&^4g?b00YYpsXiL)UOlOk{GvCpebk&^O;NuW:FF%D[Ks?cpsq%-JrOa^
S4!Y/s{NKZKnpaU+UksLWPT[?ofcF<+.f.I;^vhTi
pr)"=)cok5RA=oSJ=w-.LGot&yq9w+zX~?;%@#c+O!k.}Hx@uRj*|sp*gVKwDR~d;rE4*7&<rh`D%L~&buZXge}`[]A1RfYBw[{/1U=nyXj!jDe?(B4u)(cwPj
h&o5^Q`11AR>LR=wfU1y2<^j/)A*qA7:=")M.k!5TGUAR<_Z)q==AQ-<=}ak@BA(0{s03hTHs?BJk#jK.)YddOL^SyA#
I*5dE5}*PILLb$^?./,51xfBt@S40qV`FHSKO.d-:Vyh2YOl7kUPaI!#(Tgc47e"%Q
Y9WaSja_.-arGA=)ux2*jNi=NE%BYQy]Jbnm$brGQL"7e=ftK7@YNXqpNgHE"=,?Y8,s+yB<vk:H<Dr*e}wpT/SyIZ0/C.Z98?uxHTOnSb2AugT
xVV],_lv*#`!-q</E76|/Hv(YW=qBg#7gFDdmC*ag"f-*W6QdlbKy6fB"uf8W.8Vr@"p`eDJ1,K;tq>BwTH`fO
&Shyo,,89!<=g(sDI[8X/MrxreK.uLvPA5H$gDO]L9Ssaf^,k2nar0D=`yy$<-iV?@d[P-avFU@lApj1hCRrt)m_^+e[O/a
[@Q!0-cyErF#=rR^+xyX@<j8g6FYn+bV_a_vu=z#9TpJ>4H8H(}T^n4-D5zbOnz/HTX0yXUk$/kV8]
?Y!~Z"8X1O%P218+g]+*U3.`M,BHA;R%g7G:]>I(C"!>c0E79.
2Sk7eXF?yu|U(ly]M3>2to|#"Ns]8X3J5&$>sEn5ye[;.`3Uo&|7=kwcxv*n{TFlcjE,QHl<$f,L)B=eMd~.Wp1<NPR;"UEsHCM;QITI;vAq8Vw8`aaE=H}_+knGo3bQfkAh<hzj8C%JZL8gj<`,hR&ET/XnC
!Ve/4qIYW)ae
A^)ms]7s6Y@@Jyey1ecJ.<b5b#0W)2jK0],lu9pk]-*i/s?+kgVEs<"O34,Z4xL|c|.wpQJpv_kBWmpSSZl;!JgtdtwwVC."^D2Hr[Hrxn[*ETY~A.lQHwY4X-5[K<g<?,$ir09)lK8{g]54-Suakn6gKn+>,q=D"BOEr3@"$w)S9S,35^K6wPN[C{J%hW6UfbaPgF%

h3dIH>;Hm[|Cp)(Dc8DY-s-V>1iu=Z#:3f1-[1H<QAz9]T6xSs>#vN4&4P|CUTT]D#`VO:;_2>hP}4L4]Rtq5`fJS@Id,5WjQVeoOZ5=]Awp|=+&"d=%%?Q^+/zPYFB!L:!.~;oqL1EP9^jZBJB8/6|+:+q5l<#
O=x$2:S!;pI.1X}fCNp<N2)s(>h-%$|vn/B^)2l@vft;G^Z!e<*U3hKbC9A_4:N*M*UO&%Mrg!_O[4(7bQn#%,vEHHkj
N$`"&Rwc(vfW/jLv]GO!XZ@v+tVY[,)&+U,]&I#O@_D(ZH`q6#d@8-E"f187Q+A4Jm#>5,LI(itPxUK<x^l<77R1!AO.F?6x)1&H[/JQD)19tA.d1;r+FPFmt~";]J=:O[MLAkNnJ)]/($q_,;alUh4HX]bYSfc(!%d0mVRX)yF1WuN8*Tb;bsm8d^(,[O+98w1S47#UgRk<<9[=InIeEuNjM))Gy9aPpUWFygg4l{2ns?XDvcroew2y8I+&*VtaltOfQgLdlRWOb(FpO(=}M_Qa<5WAo?a(Wa$=&T
DwC*rM"4%;[$7<(0&`Q]u-2Fn=Ga{+p#NRJy]``l!*K,k3M/VbK[{Z+ymOToOnxC!l%E~CbdXSh8eOe<dt?Q<&cCFDR%,v4T&.BJ4.L6]1qIbTFW`@}*;b:49/60M(/w;dzA#YfP{v$gx$1g,AK1W0yAo4P/]IQ7tk?p:Xy
Yp=00j+"`w
NlD?3X0q*I)o?524fL=tJ9bxbcSoSPe)n%*/Mb<
6e.ufVae(OQ7
7(*;/VQ=Y]Ar18eD8*+xaJ2xE^{&[:R8U(gSbwi+7FvV%yD.?BO@-:>[g[YX]oX&1OR;KGf<F@4F5s(/xDtF[^5K>&aM{NT)w^W)X_*oR%oTa/!n;Sa:0R8A1sOoUl-PRbt/N_q*O!lM@18INI]7P@YZh)Y5gQs<"=IQY]D4
SW
ipI)Gp+mKdC&YhT382MIe4rnH)}Vy*#N9;>`yRN9.SV5Lpeg8cfBc-T^|W~io/uA)vDsgTi"QF*dF^A"e$t_@az@=%VVgw`Aeh"1V%qB1"i1/K{<<mg?24F&L%N2XhoRTQOIr6e2E!eh71yG<v
_/4+DtX}In6_j*K*n)>FsIf@F@;H$F4kKf18#BL4p1-@"gjuUm>YPS,rKP_IV#l3D$nQ
e2v:1+.ND^S3hW:2zJ
aDB8j|(petV41v)oHd_-Vu0
`i+529#T^gc$en)%:_7B?L$^?E;
.^p>69I[Thx.T}mm#a81/Yi-$&QTq04-#1;e%J=^E&-!*ZlC(df1aZlJ:z!wp#;3Wf#0qs:{f+aEO/[6*s@,U@!iCJWBK=J%)47/q?ged4]H8iS`=xacVGGUnT2oi;2jNwh`={Hhh+(]PP,Vd4:Za(nn)E>:VS-Gqo;
P}dFYQf/_xmq-++_6^oH*1
Fr_*SnAaB@1yBeqC}T|jP"T3VPal[ZH$2c[?aI7h=-1EIaa$$a1sFP/Gyxlw,2V<)qc6yL@-wt
[v^*>46Y1lla+oU=
aNE7T7zVkS[n?:&/Br+FP(>mofCNhG?AR^X(vV]&fI@Kh,aeWo{*pl2("R.wE%GukY7l%1<MFiZ
F[1hADx.&cultjfCgF/,LZYO,RLe$XH,GQt;B255ao/U`pif;F#p+N:&(Z7/|^l+MqQE/.]EE84V^vqo49(d1od[79KQOER1GBH7{cOr
K(^z
D1Ws5(Kf30X7(1]xeSElsmfWR&eu_2}pFqO#m9xCKx%*NKohd#e;3fi*X*)&PAdQgT[noDh8@w)D:<C[8&keXdK&pkFXv<Y6x2sw]u;;Bls^tG6/%aSh12kydLz*y/!8>_[1W^{fbE!^$&a$sF).lA+%`pwV*:zn!FbyV8X4qX5rvQ]Ubd0,2D~)|ZIf<vO+g@c&g+_+,*4IcT@Zkhd8@;X28g)VTlOAbNAgO-yORVd*j07]#/z`PA8`%hki[Ag1QrFCK#0rN@LG;tbt~14EfYY+T6&[r7;%557Nmh$W-GxtR,=2|*RTqeXwf%E@cv_![w"h~2
a[+if9$,(FI+3#denG<{B]YS"Jg*jv<n`Cews_(p)"b-_hG%(G?n(G-UNRE|=@VqPa.k!<u#*e5yB|_`ERjg
9KNM
2|v|2BwaF<GrTY,LLbRjO5/~f3:!$NGu@8T(U#`ReU(}hXp$7c$YSrGrO:cTCKoR);*Cm.jlFB/
7Jeq=x>{d2pzFhm?e/`%&ct|f9!9[c)7JurYV4ho[YMv:t@L*G$]X<@e-_@w.Qt}DOWd

:Pv5u-Lel}H(LC*kD,V$NC^qOh!0QglbV#C1x(e|]VN@<N-DPZYm,!T6AN8GI#&$!BECS6#)jUmkA2><5Gh6wWChpZ>;?Qcz2k,;>4>LK%
lBw;QLU-6/3LJ7T+vY02snv5^"lHh/+<)F8-iaR-p!&U`(lO?
]Bz@S)(m<G>UT/C2GIF;8AA<xf0%#1suW.{4He.]MTFS,`gj=Fv&H<y75"Zc|+HVPQ
h$N7*S(5CxWQoi=g)"6<4k7@>{uSe3i=%+K%GZO|g*!;F0uS4m&ZC;G.r>>3N?9dlesnNU7DVor@uTgo[WIDy9c!&shLh]xx#CfqPj)q21a4Q#t^nZ&[_o8"7/`^dF05uzU4xv"aqa><g8%JFfUDJVeU!s9"V%V
K[Ce<O0*"!a>T_O6Sfgl3R)c+=A]64%x:d:$tetThGXxg4$rS|__gEJ~2]X&[Q0Y:I+<A6*pR"bb.~Kjv0oV5Q+"?)kaJ?%>@_1Cl-Wm4lBB3eU|D3)YP4df`r:.J+ww=hfP7SOJ@(IWk[vI-p.7Z?Ed
Jeyv#%AOKj:wh@@Ua5,t%p:K3C%f=P4TxKb(mQ}
5fPHwFB2{hQ_ED5hLVq3WC*F4s=f^.8+Q"v@C"MSUgJvtKdG)ab(QpXB(Z)
2op&z!5l7wOlPj/bCcFnq^EP6IgG#f`d-^yNs#4v2ad43<"`JE44i7S;$NigiP:m[Qn)wh&!p7Egu0?[OZK19?`weR0RY)B(ZW@6dRw[pI<HW:&>~)X2LoKHcj3]/1D/4rE<P1)#"D+!)kt9?I<$pySUk/fKmgy^DTlknn
5?lq;-[jkKaH9E$rY;>xCr$F%>T85{+6*zz!Dy<F!B"QW~";`m;-[1-cd_DEIX`+tw
3Xk/,y00wgLJJfc?$t|34n.M4u_#*_MIbcxO.,lDpK/
pA?vTUwgl`_cA9is08a*epDoIN|YjlHT4JRr6#jn*eF:-hlkU6o23;%koS6*>]FmeBR0sl5^DCnwgB40!)tVnu3!tUApfmQdSI5Bbx6/PWul7/OkPC=8&:84f:jenWzC|-e)Q=zb`-Mq=)oWO.%sN<:/Q1;%#lJIc%Z]UK30}uu:Y$
>bWt#|$/-[8?:P3cs_lB]rPcOInA(4eaEB>bU!&OE~giV$q6Olp,GJ<;1Km
IDC<NQ86Y>6xE,9J7O3Ad-]1d--hu6qF%$j&YUv$eB)zOB:BeeMt%|:)^6ptUz2V"Z6OsZ>1s6png[4}isDHDKgN%os>M>-OiCG7m/B4R%e}K#WE^Lhu[5Qh*1t&5+X
hS
.l`*D_v.Ct[q1Qe0sd1g!1,5Q(>:2Nty!;1yoS4o5pwe|XUP0d!*,jT:]-(/m+6SU?((2PzvK@#P~1p*#URQ.0I@d]<PqV;4,?Cpu$%A>yfH"**0o$X6iW-q?hHqMh}Ale7b+5VEFws]/Q#XhTl4Adfi?I^K/%yH`nBhMGO$VMl2V-SgTL#Ra*xIX&/04fne0n8M$3Dgei#PvK>]aE1RrLhAp
mm%OO.7TZ1A2<3/Uyi373Yuin"[H5CY9T8>Dx]J2`Og``:644grtfTyC7IU5n-zwmnM>;-v1D,p
y1P=5g)43(=,(dxH|6kb+D4?enId~-l7C8mCb.VN-.^uUE/
~9E`B27mIv_eSUTy*1a/KtaRUA]_l]J*%&[5FivV:qN]=SQ(a<,DzoJG|2MeRpv*&)IbarIne%:_W]2
Hf~r1q=E@xsh?
?TOuz,kno$!3!)G:LmCD7Q2fj7OTG_P>{XOZkkmsmxrc[(
6ch%B3ZSDC5(,QCs5D/XcIY{snWZQMp&$R<M2?Z|p.EOaJWC1`Dw-(TSY}%p!>?e_E,}pye#Ks75dWbq1!8=*>0^)w`gSyhb@t>z#@*WJE1"v[n&II8pZ&%x/"*:xc@2,m6io[AfQMW}u)HLcCKb!_@Dn9cal3S7Q(WngOj2Y>
9V3Zl=hKU2dw5sce}i}.rUr"`bXW?d@lj#U1N_@s.%Rgy?4S5yOcXe{h,y
kh.JI:PmbYV4R?=h4nf.h"#lm"@!!*lWR.bOl`lS]cNI3ap
c<H^9h
g>AnQ(E(p]oBN1[Mj?J_Y_z0C;VX{RsG;l<"v7EXh"*AUqC5l/4"N+a_2Vgresk<TD$JP9!JbpVTpyE_z
9.B$OKX4>lF`#
MvJ`e7CBm8jvZ&!+Nj?<[US`%P9#$
n%J%R#Wl*jXC)AK^n({cuw.o>U(y|1EpCVO(e9-`QO28;*ev^"|)p,JB>*:^zBk(xuUO`_5eVgn?A?srrbZahe"L~UL&BeY_[5LUAG(;*DKwLR/SlI"4`66(Np!Q;4c(-[`uz,=[_.}E&3B1L!;kK@0[pI9m#Q?wLNqi,3#Ll7I;H3=3<Rep_24-pT)ZqO=1.*q-<CCGysJlDHGK<+_55_z(|*,fSAA`
im=oQ^a9@XaGJvp?!580k4Ohbz4Y(SEH3[w3(]<;G}S-nt;Gc_Yx#OpjG:01Rnf5bRj*A]u1[)I8oK!u6+!%enLQLz1h-6&,>QeLAL-d-a#C7sK8[cB
ULQv@JJcd735ujSOr5)Jp!_?aoaZ2VIvq*.?5qO0Y>?k@{l`$VxIhfrc?fwI#=9<V8_D4pk8!iV!M<JGfy>u%DER3S`:gkZy7Wp
;.q.n1>]Yau7Ary"$;?+[oW@Kt1}"}Ss/)xcT^D-8F4!UcYMLV+rvz$tddXJIPGt"xVYVUu#&U.G3r[{UOk=Lwv{IG4;,x"HV>$]E>n_:^r"`N/CU$PR"%@@i{LV>mJlops%gGp+n^GZ
?M_9eW^;w(<Fo0zBNg$mLv6NEt[r:T?y:L/Om<=QQMnq
/Xd_T,UXw)"r3yX~=_,{edz"d?xG,%0
J1a.+cPq:cY*LbcI)5q6(e>~acYLR>>=dDc4k{dOV.NYqCAdQy=ri&L*X,1:ae2<x,%PX~AH[(pb[eKvFeoAeG[|*H01U!3KT"Fks
t,,)0bcSpTt%yLGn4Nj6%9-m5o#<4
GlVSriNDRYNf`A%!7@d3qp-HX?f{${9UI[`dp$sWa~1FvDQt_-">KBP*Chk3iH&"9raB=[(oyl5c3]-oTx5
k+[bBZXGPpY?i,@*L:kVsyLZKL_R]a%DR"`)qD3K%j&pN$q2Hi(&Xq_n9G;Zc^uC
.j
&eDaUG5$d6hKx/k5)0Y1md"-&
,QS`Krh%,D=nws3FUSMOusi_:KHK>`*G,8
Gm+S}Uc@MW,SFtjoc/o*MKtDpLKj"v}T^spDgjdi8Qve%n?gByZQH40lUJ]o=*q8%3uTJSyL+64Yk3%iDN3FeRUJ8?9AQp<al%d>{-Aoa/`)!2)/2U.16P)+G7e!:li4m$cI<LZ$Z%7KH&+^+O^/xKRt%1YF99NBBW>ng"{rmxgF(=Ipq5K.h/TsPD14w?!Z&G$L1oD%T5T>h2X(&4wgRUBJ|@iTH^V&XS{#;D&AG<8,aW2OK<5=rjY)+5Ou=mN1yx8jRf
0R_J={]!1@OkGp63]$7G-`?|fvmZa=S,^$0ndLK!:~-,K>/AL5D)$%f?vZi+%9i}D4=)hZ9(ekF*.)g)Y+_r,YB_cl]hDw.v^5k
E!GR:mLYH#aULGn;Z"bR@r3AOelf
wI
+7"7S{XJpVRSv@%/N84*CIL$"g3w8e.w)(f@`&65K^4#CUUE${Rk.T-VZn+>Yv:|#Jl2C&Q(XS=-
I`PO]Gk%9ROWa3FpWE<Kfd;P^B*xZ$$TCz&,MAQWbff[l<d>M4_NI`j+jZq68o?%dk8X)
laVJ8z#3k?a]XYS=TuxHV,?,HUl;&UeYI4}ff3u5j)[
)DB=@d[/s4}QQ.
@9k%mzcYU[
dEKfu[Tl!`ZHgJ/WCH{7N*3
iyG1ZS[E^UD%"2y*%;p`NAy>g:</r/nUDmTB0/5RWAxX}H;b!*Zv|YJ!)Ac(J22H)yA&>x
(,(17)?&eyVoni`@euCnSsm[S@BMK9[_+3UNA%hx0G#~im:V^@E#.01CV#AzkT2Bw/u+?VJ?uyhxiB(,Whl1f}TUyV2Bci>[5~_#h[S"YT^R/l?{_@ea;!<>&;ae)CP|!C!B%hg.&l,b)@@C$~HxSA"qC(ov$F?~fOGU/?jbUgXyci4fNGaE%x)q+Of=2giGxIS}9z3!mXiUGW@A1_w-u%4cosPJGi/;^z2Y^hA,"g2b@OJ0V1fN/Joa2r`-lQ/vR}B&dicVHqg84kFD<#N8Qj0up}%y
r4Q05c}/-=AWu/Yf:DAfgvld<RQ;}_p1P<uL(Sdpt+|TepFqAELh~k{9IX:A3et2B@gdF
hh-``ekiI
J#pBu(-Bc0:UA&(sk..z%)t##/Cey^5qkGogxbUf0/&sK,WvfkLJBRp)~slP)?,mwd_P19a;3I@Z9hEvuDcPEn/=1=p-%E;M89g:+*k%#+`9)HM,6Y|n[M@1JfL1<j-*=ICexsdpP[{DPidm*aS:mDr$~;|VuUs67i0QW7fF["sFK`c)Fi%7o<y;+fzP=@`Pl1
V!hT)T`~o~v`-WM8xmP{LBGr!8Fv[;WH5Q+:)s4>l&k&?M(x(b(NI
3*GA2E-<1(2JEEY#W<qd<Bm"%C*;bpe_+Sw11p!#,K1Z=~*}5Z8m!3t%q$IP;EQ/
t
^e
r/+LOpwQPDGYR*akAXxhLW8OfO((d<.DFG!S)DeXJ{8;@u65nw:0?w$a8%gN<u=ENVqoL$"c:>aoIu#V4Qu-=gY?wUvM^Su0m"xg[ZX4){CgK.e|cDbXbZVAha%1xS>}<>QVlA.Du$F$aQ<87xqU,:i%+}Vf<z]1rg2&b#t,bfs&6tB,Xh#:,vGnmYLl;SH
jJNm!h$>e
$HH6`ldDR3uINyRZL2rn^t@jJhCcP`->0q)p$cZV^:VeLwdm%gT!vVQ{^=7D,9):@8@KqKe-^p1?`F.4Gz&>$G.|hYE{>WnykZU3%x+,qdH5yA:f_AAz@b2YFBP#+M+@?9,MQ[J5I>/P,8r?BpMQ!pPBRxiQE/xRG`DVq^%5%unjT(I=3HZ0oAGjooh*;mKv_VN{7iHkb7`%QaL0:+@9mDDqq&3O0rdrTSRao-nx*^/S?1iygVTWunE6g~TspNK8W|A3:,K^]T?&LZ4T,.KGkE$Q-
K]aCi|%o;!E^oxdz!tIE*f^STJ3sk$o!f$8I.Y!6.QXiYbmBsytbrRBHo&=}vBLEu,bEcmZC
e.+Tt[>AD$%X"_t6,gZEoRuw#3(nJ:BecliVp_:UxaL6oqiPeNHXm"7A1@3e;bWhu`GBLXzY
VW##WWC0]j_<>7=!0Ge8W"
[Ocl]aDocyK7dyHC|x&/;2Fu!emb<ifck%Tr466_W!w;&^_(_B|wEty%kwtEU0
_&@k^WDHM0,)3$gRb
"Ga|D(Dac-
l=[E<dW_n$*wV-I@9O#7nY_ni5u)*q=A](XcDkf%eL"JrsNGB6`bPXL(1PKH%jrg`MnjH=XAAJ4K&HLn?a>Q^Y?grq[a$ECHDcK`iNQ%Q@Yh
c%W.8`]Tg1;<i<9xf[G-Ju.G]|O"Sjo41KZ@(=q/`/I;^G*G(.yJ92_Gq9#q]>SuAYowsHl&c!1%ekNWacf[LO<6s?TU+KeI*0hwN4TP]T26=3H[$-hHJL-1En<k#~0ht<WPCL;+5{aPUn77k8Y.fR:ZZvLbb_ep
y-,[s%]`/N/*3(UD_+61;d7Ay3Z?Tmi4]>fw)c7b.K:QQI<FgqYMD81YEot2~:UNm@EGAftIHX|]/<Nc;%!kGBvgA9?BC[Ed9h{gvgla]d4uWJCw{27yDDY
clGwJFP[z45R7Mo5aa%P}.):6,6Eb7n*BQ?yieu[?ket:`r#6%gdSDKgF5|ba&=vmYOfJd!i.5f<LBNsx.Ps[(N!oL&%d+QGf95YG;Ei9&VHI%efq.5^VRP/wDv=]Zy?e0JMQcE;~V!lS&di_q^Xl:q0K!oNgrV4/eXh[)G$(R!peRQ!;RVH#xEuDuy0Q*jy~i,yU++ZkpPEZo~ohUNF=0HcL#&!EUyUVZT[&SguTXfoD7~OaGJ2_np6.mU(.xS>z2B<3[,qxG;"QBljf=Zb|n)1q:OYmfLw
3@=Oh~h-_}r#vQ@4,OGWrh[*DS38sM[6:8@}j=+$`!E>roOPHfW=bG7:[aa|oioDrJdI".q/KmW7A#>r/K+*9e-/<+[74yV_bJ9:[i.3h<>.>i$,NnrjfTyl&kHq%GLIT2>Cv5e%s7P?7?QMZ(C6"aIL<p+-Jb:RAu5jI^+5]Y`j^jp+PL2/pva:,,ObNZ:vArUa_*J3utGxm`YWn;$h2-yE-@k|#sKpj8B#hG!)#"UZH^#i79<tnbQIqbJ#H_DR[*pMh<yLgKQ7[&FAlv@iqPZXwJ<Dg"
Zix!~5:hNB+Kqo-gnr,/`*4CcF5Jq4x);/,<`XUt,^Ovj^7L:gB8,>r$YfA;j_I9dxDow&Yiy^v$>#U&FF[DnkYB,0ke_
e*|n;;@v/mxgCP9>ScJ-W=tDc-$N<sS<MA}VB
aEQC$Gr+^NhZ;9b7oWl:
oF%`+#_sRcl32b
eO!n(dge&/;<*HJ8P.<.<G`O!PbRF*Cid,"T9J<t~opNpfF`M.=q;?1[,O*_
0;gs"9g4;thz;L:@A~h@6gxUc*odXSIl6VC0
!wth:x}vE&:F3O&<d)[,#`$kc/fw_5a+?>bU,sR(ODFPoIc3ysKlRT^M<Ga-Tv~?a/1vsFKt{8gSz^;<B3NG+fLFUoppR2(J$W:R1@GyEsGHI,M8~#bU1B]t)BdK~tM)9;rB!<U-RiW?Qqcj/;zXl3d@8
nr:iTLeD{Ro5-QtO[4.ftL,p-b@HUqY18<]X:wZD$o0AVp2+_(@l;G`%U%Z9z^c]-4]CRO8.z
S
C;4F;[X5aBnHQ1Ug`m_HD<""@q|=8cFJ=j`*$G9U$K`Fj3M`$L3[udIN=G[8-SPv*Vaxdie&4*L@*0[Uur%PgXq%zEYk:K,G3>A8c==l,tObOqjK)ujQRyZHd(Jnjb_A4M`M=HN=Lh
,_S)bNUDt07>=.rS^@7+3r42vUn:V_xCrpk=lxnmOsmPMy]Ki^#Z(Bcs2cca5%]VIMmeJp5ab&yBhHc4
a<jkjN
Geizf?tLaYw7][gwGP$AY_]#"GiCDDCJn&ijvjw39Vk<VT;mc@6P_na<#!v9wqLVJ9<XwM)TMrA|sfN2hcEbF~j8`
x#o$bB^@YoBZysq`M,7#qvvyq&LMc:O>:WQE>Lk%ejIvg9*yHS!![hv;H4x@k[AJ`C!}GLVMdv+
OD$>RTHcTlKWy;KVf7jlt2FP>`jAO?STjO6{Y!,)Kx7HVZ+<4!(W:e[3^6(^ZW%u>+NCKwj`jJIP_?a<x)H%`H?CeuIFbYIdxqVKmK"E!12.Y1i))mI-Vc7BuTM_naffV!AW-%K!X4QnO60-lj?;Da$M2mClCM;RPjvNxg
N5&n@E">Lbn!0v$?ROX.POl]M<Jeb(:W|MEg!+q.lXuKs>X-nj6VDUr2{.^HkC)/1Zxk+y,>.94r^GfxgyJq)A5ON`8>$4!G.U?rZ?gvFyZnQQnGy?GyfV:2:aIRw8yK"BW0b0~T6OklU]#A:T80-$R^26Yh)/#8rd^96Yahk]IU69l`]GX3{+{83<]y4g^jq5l/d7pT"b72F+V-B]
X*n-R-8[+]k*TkU6(*?c
9s-vi.svo*yxY6mqx/dXo3H_Hq{^Qw2Z*4cbI.dp}0mI6YJ.D)q0i*[p!w/ll%Htli!.UWrQU_Q/}H;i#[_KA=6p
9(<
=}2bvrkdrX^
reqMTqgfnE6AqBG0f5]6QOHaRKyrg8yqWD$xJp]/Ac1yCx0`lj.sA]4t*
yl^Emg;3)+^>27)!HHG/U[XK0IYGK++-h~*xv2`X$@Y-&rQVr(ytUM/bE/S^p>bRCxC`PR"`p.
HjA]t9-kCFY+K]34rih_.Qk&I
kmPKFV^jhe4T}/zrB9EY*)|3gVDwi@@w]gP]NLY2jZ,SY>j_b/i`JT[UdK/:q;-MpBaTe6VqvaL7wWpgGn*A"j:cl=V.v&Ig
mTDGH~Fc<E3Lau>BDA@Q-wrks7.k;S[t0NSHt-k$wO#)SybUxCUS/]l9;|v>Xg6BT|Y~>6u{g"UCf?0{p~T)H15vni>B8x.BtEA#B>?Bps
{,z`1e;_<se+9+sOQe,vD@&bbIUovFV-fksw(uWJaEIMuPzpCUhFaUjEy_D,J1[vT%8sxg#cb_ekYfbI&6/b
7=i,JM4R%7W,mYBwuY3^]2[G<fgiSQh<Jv$@:IB&mpn`4G>"Jui06%7=f#hV^Zn,6^I%cTJ
D9Q~6E+4^FhVi5R5x=Z4yFlyLr(%"QfNLF,VQL7.A-*pwmbyU~]fH>v_a"/4Ra%qxZ:nboOo4tDW++Q
.*k#uT=a6C4,mz&j^fXC"nt0K^cki8qfYK7o&0&%<ODZ.ly*)5GC)&<`Y*B(:K`x={*gN
(~9<]GSXM#4tl|3MI9oFoJHCiwIzlk#xjj4aug+|^yT&_?s-n-X3;9
c-V]v?7gN7.T~%d^?5p
yKY9_n>x(:8]QRyF`"`a">yJj$Vcb0MVTNwAUq::UT`NqDdJgkjJr/S6!alvA<gH=5,rMt.YDaCFtocGgRzvf)RKGiwL8TR9
,vO`@sryv>j3KD3I7#7)I2714A-Ij0<y^E6g70s~SB`vWaN4avD.82_z[{
Hod8bGDPKV.1ivUm<_FWPY~Dg>RhjeGnCQ/sbTjK&hamfXja1(SJI0HCW1#_umApIVq2C%0$_`GR{MR6Fu_x2L+^$i$`C=o5*vhP!>-4}bp+(jznG3D(Ucx;,aU/WT(vI>+mX^Rkc)FWR^5Zi-Z10EV^1]g?qcqJKuf,sXYLs_w:w1wRxQMs:htvR6)nmI<rp6F+*yzfLsX^=e1tN[J5}&V4Dy{!$U.jAqn^ex9[<36c+y}F66GNa/lX,M]nL^:[[,CmI-|tFs+3kIQX6CXC(36#<+Z`wwvjrLx/9pa+$b5
[m*7z:rrG6NX!,6azqwQ%*<GqKa0[7msstja:&_#hfMs5)mKd_9)nE"3FAW2b)Mmcv%B2Q$Pqs]R<;W@b.#Oa1;17YrDKO"$EZrG51D-PsD3/QCJN09nM>8,
%wQ@kmazuCI1^j4q7"&:]8n=:TC,l:q}Rp5F3pw|#~Y;)M&nYt0]8"[sou3:mP8+<C4x2JaHs#(4i57A93J4eLX[e84z1bkdRUn:f
X;c6*OC(*ewwmF
PQtH~eW?A.Ki=Yx,i8WD9>v.2fH$jvdl0"Slu1F);$H[-kNKr+]ggqB#M<[:-8g)zd_#&Z:9!BxmT#g/8,:R<U_hF909(TBWS$u.Gw^&Oo6c|#>EweOAS)i(X@_+ln#9-da^56jlw5ssdg$HVSj$N=KQ2:XBxdE+t
962ld&dJi67TFo5rXs#JO)H$U>[p6JtH2lx[4r.yZ>jn;w5`;K(EFB&5h*7u/7#/-pcc1o(?
GK7EukQY<CVQy"^M:^my$QD9H>jc:JF&7ah(4*N_sw.KS`h{+IRC*@j97h[kW-wxVb`v,oM"]?=.&=2=(;&V-O<|r}2sa//yPR%{72Q]=qh30(22wXrG)6@o?2?;Kn=o1keRS&m|87H:[R`)$"(XMG#]K:%,F:y!*lHuG%#jL-wVmzGlrg

_!ITZ/p$:5-5*@r^lDTq5";p;netkbKR8,kyH<,W=;TF.`6ry>[qB*DA?W_BK@YaA.
Gq5dA%B*bXMq{G!scC18jN/$*Rm$8.hj]2hRF78spwz(+.kA:75uCjW%WgROuZ*At+@#JOrfRjBLIQxRWL{GnV
E5u0MUJ^de&?RZSW+}YkXu4~@"_9g_jq+UX4E1v]R$xhXB=X[6l5?]xytVi;o!1EZ/vnA1!
oLUWo.@`!|B}T8`V;2Y,(zG
)]/[G13.N^/Z@A
Zk&x8_=4G&K
^_&z$]XW,[bCWjpc}%fU1H8)SlRwq48TwoD3VtjvW(dKB[e-3
D^Hh92/*B0i^mZaJP=].KLN`j#Rp!^B8nd0ojc{!-4wlo!K>Sw8ckTib*rSv<fGa0hl?0?{E[*fLf%Dl,YYa7UlcGV|X-FI,z,L
vCvO&A$vY^
9M?I#VR_FO^zj{rD%<*2<oe}FKK<Tra^Z;-PP9D-7H.mSF%^O~9@6m,yJ-RN;-L?7*QUEFNJ<i3P@8V(mMZ%Mr"nTY3,f9yY?q@x:<Y,4*+x1THMI/]gIg4zQNQ5#kAa[cO$A?b7N!S&#$[vDllZG+EG)BA(8^YxJZ5n*Dld#h^`Y4=JR_N8_NWf#-c5lx_g:qc4(o*J</@."&`~&F:cK505R>8eG5vD7q:EeQ(t-,8<I@$((Ad2%?DvmbR,k.(="UH]Dw@{I6KXl22e%/gAB~stQGawUJ"4Js^_oME#Ewlp:A9Glfoj9`F
K##ll=<A+{fKlV^C,2(UsBPO9/.UuS+/]~N{+Wiw:HD}BXiz68P@Ds
0bQP_D+^biLg"9NpIgB[|..Vh0RY:=K(XP,/x%)"n(L41qJ[zR0Am[i
T
3rsl_)C;vFyN).F_qGhse>P#2L%%rp=QjxBpa8zELn7?}]!:!3+QPw44)V"5!yt[a4.QRL@6nUhdCCH3p+Q2}>T!V60rf)euh9q@,KO>b],9#.Qa[AU50Yx`Gh~vnwc%LF6i5$hOW0#U=cAaJF{]@%+&{Ij.ccc_Pf|eDWS-*QBl]@%sR%jRHGsp{l2rKg+B"d=N:6OK77"Xr_)^]y?>^x!TT17)l`Rh+b(1ltvyI?MI+N.$&_k#.^4A+9?EQ5-q"+Z%?f=e02/Rm<"v}M7/%1G=b.(i~G1iJF
)%8x[9BuHy*YM#%w"iN1C/0%G=Ts^_P5EAj*CwHF@<9_Ix:>?V#39f(wMLDP/)H@5+_5xg#{hdsCGE#MQD^dwg,vpO?SB:9Z59XnyZ6qO?;Bg$Ik=WYN#e#V
6TMuWc1p6b!
+8$Z*ECj|La[Gg"`8%`Q>/74;!blFswaaCcB!8]O10/,[J$*K:.^cV0[[o+;W@;<LBe.N^=t!sDB8xTh[&HxJ^@?[y"oHS*2`*ys;Li&2N}.)n%I?q(O
"a-umhxM6o:66P3ONiwb_PhDS:<3xqLg"BhM$P^"(X
/*!_@Kkg"ZCa5:
dnm*D<
%>-66u<7SGvug6+2v9$xXva%~tlmJ_953?h8"@PI.$Q5c$&4rqY&mg7N`3a`qGPWN58l-4CJJaVI$;wys..v%mTJdL)MWrJNr,;4mvC^WyMWNv="jj(#0H5RPqK5C;0.Z0P=]::m@GflIo^AM>dyac-7~(~q-Ju`7w7)MBbm|DI#4`wmo2%rXW_W!Y&eB:im]L.WK6c2+s)lL@s#B6en>)@>(JC+~<8
#DnXp5.GPY#?6hnHB_cJzy=nZB0)=Yq7l^Py1]m53G[9tCbFx9s5KvT_2+1VtMJ<VKDr+8>,s_TF;?`;ht0Ftz#(D^EIaw_56JA-rHG?UPC)J*3r`
x&9L7O$xA:;tR6[!*rZAZ)p>gF(WPYDqmr,CkOVBVImm0fD5dZ%^J.>&@o[J}HUen%!/Mw@J%w;(F9~]lm7#st62|b&w$S)Bpr~vYJ6vXJgmTOO@wrh
Hf+,_8HZ{iJreVAQ"n3Tbo7&X?*a>-lYwe|I&=nbyFTb4qT+;NaPc"RRY8#wSN-xjboBSETd*6:biB:)SN$`c@[J5i~aqS1;Eq0j!jM8p`~*8<o7:2_(7"<RQQNpc"7<75z2NXB(3uIv8I~aLG"*Cci7FnWFody5fR#p,_qL7v"<Ny3#Vq=<hMc1.aV:)<hb"CGb7M)&"H[>wP{2:w$sqZ|J?5>Z8n3qhxG_`"G9K,)^}d~j1:|x2GUHz=s#QT.M7SS!R_zRE="b?>iDXBQ^>DR+-9YWVV-KkHzc}hu`9[hVUaOvn0sA2a_Gh>2XXhB)n,ApSZwiayD8-PSD-*BI<MP0D8n.lKot<!f"InWYq73`x"~;]LWvJt9]zEze[s<%o<$Ao2Kde7p0>X)d0F1@"Iftrgl)X::)<_f$Yfje8C0bMCJ,bJ+(h:X&zh$,d*Lv4=JU.^C6xNt19KaU-B7[r"(uCep5Z,&WZ4XV^%yG#iYZT`>hz@e4utoo1U?#sy@=t<UdtZ,-W^(Sf``7nS
sX*F>oVBT:@X*NuInOU/g^l$YV1aQQE.Te<GgrO-IG$;i6ER9`Na"Z$wn&*
%n:46*4;HJ;TF|<0-um&Qe.-<R4]h=H8Bn(EeR/d?pE9yg?0U
#:0Oa^S4nO&,C(Y)`AR2t9NM&pm<"ZM;J)
Rbf_D;k5gNmS4T*mn;vQ48Xl|2Ir];+y&WxbpM1ck1xF(A$G4e(DVkZgb2ZhVC9u4$%dY&.Tws7-/pE$;ryEE6xI=sP#*QGyXq}lnUO240+O/$vo9GF+QfMPI,dbmY(8"wT*PC`T2VHltxoS{"xkVu$h1eoRN*2]_1yB#-M(`t0:_JLm[!qVPS1@%WhYFhD#!$g5.X{<<uFg"&$d]L(Og!.@dRS.BXQMoEU9HmC>F8}vPc*6wZd64a")"LAop>gmPq)oTZPPO%<&+DyMe,U2@6$e$)
mV`ro9NVQ0J`C]"@DuL)3~MS=J+l?@=$dBD*p{M=Uvk&oD`V&uZ4RC28X%dxSer^Pvg:rWT-vThP&IvX_M2*39tT:qJW
0CIeAj
oj.yw"BB/Gi!^|_l6|k~Xf@"WxM@OvlpFlEZeaij?:9T7G$_2x!H)vf!PjM;[!F;"Sj6)2@MPjNK_)B>I[Bu?0b%(/Bx>1-%e.t!FU9K<-!$D?dvh>u|c;M4"M4[n/ZqC[Vm*GC9O,5mKa!6%HY@dLT]7ii}7PTKS3@pC[`(JjP<j.m>N|D,5lwi9D*kng+]>0C%sq1[eyxj#w[9s$&X;%e{-1r{[7o-S(cHw>F%spT]w/WDg7dbAl:/xuBf%"iSw[2CZEI7qfip!dYnMF"YjCwU$V_&"D`b&bgquks,%,Q.EMF7i~[=TWKl,/`4(Rd.:g@FjPwJ,}6ng#nkg.U_fT(,9spUd[3G$/L`u%7se]LqZ`lCa`!j;h;)yse./t`R?z7hrT:WRw-f/]Z<N:3U#)C2MiO]N3S8iy<q.RU
-u0$qytn%*6;17eAAc)|^BCVD2G}?)//DXE-X>=$F%Yq^&eca?_Vs@mGoge5"w2BKyj
A8,iv1b>o}&8;nO>C71?G<;hV79y?ODh6_!4)iP-p~QAfMn*_b<t!m*0);;9H|$6pAPFpaf.=zSd4=BuuDoHCROq?JQU;lX?PF?4foO6>4Z{`2VKZ+w93<7Z#L/VDa7Lwp3Bs~jqI$W|KS

x9WA,KUHCDhXT"phA+nsDcR7Q|RM)QY&k.6(%i
J^
1U2#lBUuNX7DjkiS2^E^%dr6?{j"RlooGO--`aTbCYm_#8JLZ6[-Tz+*/C/gxhD:=n&fqTWfUtSiP?/<Aa=koxDLyZwS5_8y%T,5p#;HC!PH7;1TDH9haJ)W_Yr("/R,/sKD^pig60pI8nO%qw&%Qg<Hnr!V825FVhoE#Sk=Di.?fwdNq:xu"H2+miao$/p"9Ld()%xT$ux93II;DZBRIH*BQBq{u{n*(O)l^?!1TcH
L1%?13Sm4fv&B#TE)#Es(R/Ln&@`Ki<oR)MRuft,r9AHI;ZhRFU3,fH`_c+#;+D<=}s{,%i=A|vh@FmU)WPY3:EOJcU+,B>ld;!|6]:gRjZpe,8g8]qf4.ghb9D*03tDlZ%w;=X[SC+GZfgSv^9J>fZ"P,L!H3Vu*lloSC4c
WC
:-kOYNsO+MLgG-3U"UeGiu40`/B<t]@*wh$S/^:n2x8TRCWnMCdy9i3a2i2iP*BY3LRx#J"HBCa=eMpUMTb};n8hVg_tC5T[$|mV,0GKUb3g=,edx}We!C-{
DFF-GsqlXrU%+O.,&-R`}MLLs>?=+^/#}h@E(9^g&o28glRuS5z**Wt(x$V7c%RbKEPYdh[q7:;cWwI!HiHY^wLf0Xx6@5eHP,p0Vw|SnUp%_eB9^kTjC,3Us<]wO9T.m2mcT#=g68K/YD1y/Rv=9iu
Ouz!U3a*?=SyE(gw?LNIMxW=gO?/#8V1SVp!5
EWd?4/+sNtBRg-y
K"|=SMg3TFU*vGKR)>=T_8{5mDddxWJZ},y&EkngY9PdC=j<DheTB?."Fg<o_?<.wE-Y}v>^zKnN~_u_/>hxhbbg3-pPuW-Ai49/uA!yj1uO8g%I=$`Q}Ll[k#DP^=2i93r9
xYIitxs8r!Y"W~=?;f<7a5rzy*%>eNdOsgOe#/V$#U3X+[sK?l>0)V$"JNKs#3/4p^kPft0pP2"IL^b45Yu0PN@|lQA?5=(ewcFjg1kjx?:jVW(4=x)~p&Z!(Qb#mHeuHL+YR$
7U7p5>.k#L*ZA][2m)&QC:gfO,
aXr<!/<S&B:bd2d?mWY<-~/mLfXa8|Oj
nx`YBW$SUmw:FhS!V4{Kk%o/F4qEqUghvd1-e_{
i
Q[<C=@]dd%2$)Cf47&Q%!U
`fYb4:-VT04hY3&8@xw(LI2g<7cejKDn$
y:a&kNayy)w
2OII=R
~(2T$]ab6Hz/eV<I]cBW"&6@Zn;@fT3Vgu_
2-w@5X-[uqVH"F-Od/)DRt
Yf3}R{&gfm-/J.kYXBMVEL%9XQxjn(F"X#i~("P0hni&/)/?Z,D"?:)3S9396~
o$Q,]dn+0[B^{MO>Q^+s;UcWRAbQ@)hUdJ0S&5j8l;v-,Dngc+BS&nbU[[EiM&b+*)|W(Z7y7GO=t4HyUG`mv?&XlJ5!}?qaVLiwv8Sy4e;!hD1B5Tv?8ypq;VNbUax_8>*:ib6K-^:ajyP<U"4ygYuK;$TKmnKX~
fam`nCE9Ph2?NxhCR89Car.sI5M)XTMLfCwe^]V.iny=tMuDd[~rv8Lc;7c^DBrn;=n
8]4m6(&Gt?R!"BHkB:s4un70}S(X=kg=3j?!esxb,C?;VFc
5Ee`@Wk&jG&2]6"QNYM/aQ$$gJIkTo&gDBlHi;50m%cf(t1jh(a-[ov9fapc
A90a1t<rCD%-b3TVLq+``V+~qdL`odd)`]<3,=XG=2T-&3ee"hx>9yRt.3Qz<*nJZ?tCTDrHYI>_SBBAPj=yc9<6^%Qop(]npQGsPw(h?Y0
GY+9TLLb:/rhYav!Mf8)Jg2og%R|VvrRwuZ-<743Tgn`$
eoj"DO2L4X)E^rA[0Q"pg[0[G}AHs?
?B_s*qR8e(?8{5]7.#9pSf/D})uO,K_y"RF(K]p=^)4-O-3`,
{R
xv+#I=9@TF+;
:$04<pc=rPCvT%?Swp5r
JJ+as:W,j4AX^OEA_8-xq2
0]R3[Txfi!n3`Y!pX01+F5TimDGPdL8X[J_s*/1Q/x0=b-rR<E9m=
(NDUn&xN$FiV7C6ZZbJcp0rj@Wq=75>)jbYriIQ^%39ZiR^1=Db8E;0=p
*&;9|D$Q&(Aq2*}Q+atWNjc[&T.qM.Gw]k}eR$IhllPx#DXIgNI*?Q-NkSy3U4S"_O9-5)>-NgM>6`Kq"iHL6>bXkMq-foM2ucl;Usmj)PZ&/"KwC)/
/Zr+_Pn]3*nN4MG+X]"5LsPq|T~dd^N(M`@6i#)#CgS?"+/*RyO-7)v@eakekbLp2$q!cE$R
1Pjf?"1YXXYZWqESP4hg?EMkwS..HP9a8.)m&H`Lk&V$9jJ
+)",5EsGtu0CH^Oruo^,_.kckyI#"sSbGp"X7yd8:P:8M[@N>,]M.YD:J)
,"nbnI4bc>~[G+^@xW?JbFS;BY2k-$0aOc{)C:?J#^).4
[$PW6,TYT@MoU"M[y=,d"NPyV`w?V)%Ax%|sAG<(k+u=5Zr<hp?tq9#7(.~RJb67#[Q,0i7T|?}%-j];Kepo?GP!x9xC
"]qy4;MCJ^mlGmTmfq]DU6QO8ohrvVMtmTqW3MvF[g$_g?pyKQsFnEwl+Sb2IoNG>o+[.N&RwG3h-9HZ(!_snpf9D*tFCx_}1$^uaHX5KTWgM3e8H77f3AM.8S]v$9uYOx!
)%VfkVb111=L:~w3W9fUS.l/+yI
]:HrFV00y4LY(h]}c!oD"{0ZmIiHP8;r&yw:ehL9j[p4R:D-I&HuG:ul>H@TFq/c_!Zw5v,+EEBB,-XG?pT*9_MbYi3`m)DI4au-wpAZvyd$Ci*NXN`do`&Thm!w7$KEkH2.P-2Iao&BHGxDOl8oR](*"[^B+p$`hTb$5Z.wVEAyiJN6*Q(RP[WK7%
q$Avk:_-.:kt++0)qxV&YuMvffOSX#i^g"Sm1d=*&W^(A@zHb87_^M%t@JM"04(R]t;*
7_mB9=/zc
s&mh3(2*IXIro462:xvTQ9x-mi$OuyMj>gH}#8fSEZTcu%E-K"0
B$claj">_)jl*
n{S
stG#8F(5L~1NX4l5f!q(nZmM`n:tn4;cVKVU#a5Y&vn#Z#.}xDXqU|!no.B?C2rIF
Qi?ebEKE%iD=,J#]e&+End-R=Fo!8M(1@|l;,N6o4(9wJ|V+HXtH1:+V#1/H=K`ET0pL3FG>7_&YFf[vYiR}acq45Z5m#%07ZHC^rL3?/DWX^On8m;R8Vdt"UpM/F5sG#EuyX{h%]6_MI/P[eu$c(N$stZ7/Ad-Mkc<WIhGKMs?x#iwfCWb9Yf)2g_7{S,i71g:?5EZ-a2W-.6cK"d..j-XByKs%q"4lr.:e/hgV(/O5=O"3X=1XHA+<$Je,KEXM9d`*i}(?CHUth@!jhix5&LN*h8*y$=PM+%UX^$96w.!WKuAdTPX:mmt0o?&8nq"L_a!(:Ude`~4q;m<Xx)Au:iJQ$)>8q~/AQ?`j^svB8]#2kKly1.txwYC?7
9O.#LZ%LE~p7y?s36:*9&O$^:-o"dUlQ"0K(/Iyi8icyi?q}-{(@spQK<yD0j7p"Pd
z!bX"v<IA+lo=NZJxqBKmWsV_QsmW=6]|pTkH,A:E8EAFfo[%exsIe8v}V{F]uXKqNMAyQ:YNP!?}4J*~Bqt,.2Ecc::z"%p_rAYaasZQ!k-)?##2f*ji>W^+!?:~1d>ne3/6&h<NMHsr3o0<jf[B3{
59q%c740t!j.9t1@dsWVSZ-v5ttiU2pJ9PM8s72_;%0;Aj4-;@vPIN%-+"
Zrd4URN/A_AXB49yjJ"iZgy/#"1}Ai/V(Vo83?3"kN31:Q6
2k?Ut1YaA2sVJP2EMgHpW2I
DBa5xW/<03WQ44
]",*_
ieymC2k6pG#8M+bhz0a:4ou#B&C[w#)@k/
e"=;W:uYf5<Plm<VI*BrJ0;rW1mqx!CjV;!*a8mlaTl
1flM_`=gGsu!@]vSfVwfl4;C5^bAkoCU"Oo|O)9kWTadq5lIbWJ9B%l|@"#3#o?.f
Cj![
9i]Y;NzfysNZVuWSt1e-68*LHeFLSvm
`]}HN>Ayq5wrCCUD{IxTL=!GRl`Wz)Jq-a?;3o0U&rBubuxj1v-blD:[UbcuFDh(@<*.fHiDvD9W!uxNNoM:}fS.,QMWU1_k4KLS/TFbCe%$=E7TcKI1oj?mE"Qr6>jC`@jm]Tj+6^hCX
XnpT9V)3_?Jd_&b4;3gljkVV,dn5sATgp,HU6_l&YwfAP.Le|+)=m@JG2lQF:19K?H_2]mMCJ(R]q.Xj~vK#}j0T
v~:..iP"hx]N&cNZBa9)Uq)+MI#cG2s0]eND^IG#g#tO"Bc~)7s<cv%D/7JymJIh1H-%a,4dpA,EXk%m"`V
5#>bQALX
3?StU<Blj`1Iqy>:)x$RV
wk;ZosalZ]>yE#N4,IzG(J$o<JdjpHpbzcI(bft%?eKnYr-d1?FpDJht#I|y>
:OiP/`Z0e2G4Z-,sOY>p->*fa6
(h@|AkdO<Ql>7),fSO3,H_WAIF/:NYW%h5JK]rX)YdrkH;5`x/MD,W#WDA`n<gBU1o4x-CGpEB1>Bo1*O
eQKkrLHk_ZPF4d%o^LA9F
1a,8MuOT9NFO]xQy8fV?ieo},pO_Cs"$Ps[$2G)0,.s;DQ
Mu].BRz;810bY1]hJ=](KlLY6>GWud5/
.Bt+ntAUMA+iR,=7=tT(u=Bcle@4kx]@LxHa)ILnt:bGT(qN=nV-mIE>*QTW*g8Kvf[P!06n!mw<vQoIEh8_fYC&2Qw.7;ouDgo<"_V{&??];}2}cz>3+W_JP~Bs?&_,r(Yf^T@qLXo8b!ay:VyoPV6q$~3]Ft,-GehwG;-LU617G|3t;nozf[,XFV_o.N[(]UDST5VTb?ugv>g1**`sh^mw+zygT;._qdd&SDJwA9-ZtMSI5oDT:b_f7),k)~9U^b8"Ay;~w[]PFd:x]~%.=(Q.Q1Cnf>Agbfl"GMJ
[9tZ-18?BH+,M.y[+J^I&U
WBs
51Hir8QrHi-1|;~76$?h6wd:FU`-_K;jCU1DQa6L;h0*m/N??frAvjvS~tn^.i.tf8AyP?Kb*E5NY8*G{
B3`e6S7`z1b([E5@td6F4h76SkB$EqdxiC=iD"?<Rq/XL@Pt$u*8vVGq~iEjL+DSbp[Msok
enWC0XX
B3W+^%>98vK3X#[9sjo5,S&7Y.sW5
}wJU=GP(06FIMSl2`Iy[+wL27Y1;2GZ[8sQp+3Q,4/@9zc80{*%Vda!UL5RVqdjVVEklP4$f7c8L$bw$ZAW2h3vU#&R5PV.N<v~NL7&
./fK$=`IYc1!|s1T
Q4YgBe3B)m;snnT3:;S40T6sCkgKH:o2.lQ]J,
`7<e_6`F"S!DwfHvp+EX
*SI:P"d@%"g}^a+05*F.kFYIPTdh)jLE!Z*2vX:Wd]e%)cDl67o3g~^HiZ9:QAuIG",Uhs@M/-R!C8DcWhXRT"<TXSe!>rQS1%iEOn!G>loU)zCwlHqe+GTd
FF&F7A8oC1_@]3PM{jUo%ECnQs&hvbDJ0S4(Nv:ATa=VlJV[|%`V);XSVc}26X}]n_nlKx%*TsRz&tMBO.723df$t9>w&i0yBvZc;&M0SMU>+^A@qhug~@Ru}xEq+xVhbH7x,#(yIa3
iEZB,?"CuL5SB26u4ex`T]Nu!FHu3!O$DCX7fYORzo>SVq:,UwfeT)$7Uuq!3x}oM
k2`w~(%>^%0[yh?.jG_75`-atr.V,$biI+|>oe$26y1(F*KO2+tYr*KpBk$/9*fH`_]z$h/yS>{MYwkb
xB+8?
7v?gAfT.)1f0@;H2xQiN=VBe,;Q~9M=8$L>o)*
zvULPBO+J+)yToR%!ug6|k}Qn0dgzy^;ofy-}Yh$*+}.2L5S.OLTQ@bTVW#0FM,MansdEL5$8AdZXXFy_Omfrbt*OP"s28(>Zs}O=3wob=LV`aN4y_3sZNPW19UGX!Ji??
Dva~)`r;c1D<l!(OkC.rWG$Wf(Fq`67|<lGewsl.jm]).bX%<]k.#`)Smz;fZ0y!4:*W:-a7l;H9Qv$
[FX,SRy|0FxG
Oxos5.}e{=o"R^t`cHsd|O$a4=&E=je--*+?-T2Ja4":&,v,*QjX,Z8FP5j,RG!&<Qo(:o2<=Q=0=^lQi[(O]U7.0]M,p5wRKY!Wfq9#Di[)hfU1+^.3-Zc3)G+%Kv}j>iw0HK3$~!.45v]Gt</SQ`!M@H(f*H*mN*;_3c-7j;x?7!{i05sR#0m;QybJv@D^PF6!Qv7j7GTk|8ASi!J1yQqjEs6ue5,Q9aQlKbp7gmYNZs}=<k&cPol5o!xWM]M!w3s.%yZ=JZwr39}(tq+Z+A1?jYn1_[V!NtQe/ad9@s@FfSr"qaT+"Z2UlhvJz^&Og2UVT*%-jGoT!i*KrFIHET=@Rz)D/+oN
5_-l2pU&J4(~%wW+48ytIZfF7>s5Q4`o<560INmf3.wdj[%-jKpJ>R_fot
LApm9%:UW=ZZdHwQp7TxiW:troPc=oPW5n4/iZfnalBwLM{9n_qI4WC_,H[g3O}&B9hjHuK<w=="bxtl@uM*JT;mup1S!<`dJqYlFu)bV=N;57
6nM,REnjE,B04fnVyxWnH&dT/gCEuQ2U0vxN,Fi{?um:T@]GRMM:V43iJ1Cn1q]85]:0?*Y!g/pO>zS2[m%+/>Jf)6$>QM=|=pq5waQ{;uRA4Ab0<=Qr(?1Q]@FA8G!T9(W3AsBvJ5!?6>
[/j]9fuvG`{=AcVT:s!8
=l_l?L)/EVXtZnmN,smZ7BD$wx[+fcc[-wuhe}F?ls?`B)bgqc$7Ws0Hkzh?AQtls]3
A@r37`L>0"^g=b;<r_2cR@RXG*E^nEf|m!SZVwAdlXn8uX5nJf&ny5kG([Z6)$D/pmK}25Y-JEkmB
lxTBqfb>AC%0s,+[0HtGw2XSTPw8LE^+CbFKO0o0b$>9a{uKbbyrL>cje=y`/=MxDm.*iU]sX3loQxm^^#W,;-n|vS^Ksj^<MwX^RPLK3ns(vilussRSIkG;c<MB*0F5clk:@h[VR1qG>Tp`t-iOUcFu[>FCXQ3Ff!XDS}(2npN7!Th`[8Cp&xQ|18dMA2,EHt7n(JJj)Lp"(7[hLx8yTk3S7}U>6Ye_Vg2|i)M~5-;{f>bVU.Eu$<A5=z;uX?v~s@jm6-5MFjG?lb8}k];zi,Z-RP3GM=O-BShKvDP*-9p{6@%``=[Y<6a;Dw0{;"pyp$7^;c-/4.WNF5h4Z`A1Y)vAwo0_ALO4x|
[f0*rQ+p)2&rki?.`juo1@.Om7*,go3=@-rLok1j^Z-mpq&Fah+/o^:ho%;4-8yKjd|uR&C(DrtY0jbYg*S<NLn=zh0
,(K_|mc*hX<"nWu@;5V4ZLcYpsd*bjYFEJU:(G*"3J[F+Ow(k"u9R^`>Ur11_@HA1PX+%WJV8Gf3T<$i1OO#dR>PV
l<agGqay1x{>.d8sua>ga/|;I?(/R[hcO76j#*_G2$nOfBm.~mm)@elnL),Id%/5*#+:6n$:vGS7;3>.10~a=Ly/W4O[Ye%ey)`@0erhI@^2BVIUv`:,nmq"6<h!&#a7g.~m_Js#0^ef;Qb1r;qKX$T__)V[RUY
Pe[/@BWRgg`6eO.X&p]={nZ,(^jv(F!RT7klikr@zn;Fb[7gl<H.XbvRn]|a6+i9,CI^aUhZR9x^3qKCN6aU
t{hPSj4H`,)SGGT)F6@J%g$!LroManO>;j0bP@r`fsC,h{w{%snL%O-m1qU!?((*0`L9J^4]%$^FE9WIfj6S-m$p
/lQu8)k5_:87s$q"lNZGaHV]N-i%Q]mjoD,hAWk26MiJ3#X)%FxB`T"e"ZzkN@2APLgJ,&?Gv#j]"`
EJ`Ly4t~,_Kk*xR.H`K9Wf
^WmtM&v4JP*>{>*QDO:/#`O`ZKHak&b
usn
.2OTPKXJ,)b=Ut:vx,%G36VDAd(eXJW=PnLs%](DiVXXlA)2^5^O?.=Lt/%o;hU,CnYKY%S@,=pj0H_
MarH{mGX6)nC(+eVk>bP
YO$m0"SC_ey33O2L_WUAZV[TIDbnG0F@RC<l&&^_J4Z#*NT^?u/{[$9Y^;i}mNxAYMbo+dB0i<<XcT,_a6L?R;XO,Oy~qnn}a6rbtM8sIsz&`Pf"pio$u:G>]uu*52P9Yaq]#P9|+Qb0syZ;*|3Hh9u~2DOV[3,=By`<Jd/&6#BQcd&yOYIBsN&-B)WP.;2nLX-<Y]hW:2`!)U3]?R;c.Qt|<o8y@=jBiI6=w04iR]b!M0oCjP^z5oSFpwK&8Z;M*1$Ch
2NWzYb_ga&#$Yi+i%v>*ptg`-Q]p8pl`9sn2HxHx;O,JsFYAis?6^,oE:R7LWHCTPW+pQ$EKJ1p80Cu]Jze$FA!orPr?OgYRnoF
LU5*^&pf=JB^4>Bgr?73SY8(J<Imm3n0SL
NGZc#P"6F(|
i&(Jv;7n*5*PQ9zl"M)&[3Be%D97ff7h"1pmBKW"{;_rI]e`:4jZ?2|h&n-%HW[!}G{B(]1>FX6@jA(!v,ZN3?VT{*~^-.69snV)ZLCY.h7$h"PGT!>AR(c&h.Q+%FU?jkM^I-O)}Jwu`cr7DO[kE_SA`f.g~Lj1W2AO*Aoeei/^R$fU+sLhiJR
7p!cT$Ty%$$Q8s_#2/jipfex+Rv^vbsDpJ^bD^!Vdr[[l"nb=1H"}cv5>g:xu7_igc_AE7+u6%IGT^-Zq4RWP?ISKRKt%"Cp65:=Io5>luPCZhw**h.gP&w^D7j/{
5#~0/DBv;K<heXd/>6eh`F~(&C@kjyr4t%z]-k^yN8I^UeK+Zw-^g=l_]E?u1i0xgog6{ZDt8=`T68X6=u/DUi0Y~a@:_]n$U%>G^;on/O3C]Rr#DhbYa/f
ju}x
pIMa[]viKf#)O?y:kbR;2Ktn!!Ho#%mwC_248?^?r]HoMamZe!Lx9TkG)cRBxQ#0gGh+>*Oix/jt>xTu:M
SNoLyW^Xbrx_-)c(>70F$,E+t8zdkhLv_dai|E>GV#dEypenrE[^qc7IW-TPfpwtckmGOWEM/3/#DP9e28XV_cM1%HXEL_3^=Dn87U!ax5<K-+`UyZRnaJf$;7%PRur0546Y%;ncaB@_dye>jWj^{W
OEP{DK5|leT1i0YD&kQ!*7HEsxx2sYkfvQ&t>;"_5p`lIyr:!V&[.^r5Un6k`e4;Rv=A&{/*s|^H[,bdOi"/K:H]69WifQOE"tZ-,dQ
OS"gPwVMV.Ba6z.%e3MRSDhfQsA]Xf94xvO/*Q)8hZ=LQHPYo~wO"/S#Oo%K?z"xu@**GJf;F+3ow5q(n
Tc4b.j`VH`0*>7T+K7jVnJ/
5#SQ*c=lZ8_J95;m#un1vdWNNOE$t3$iAaTe0.LvkrsHdpFmZsb
6f8IGl[<ds6XRdID[{;KUpjZ({!ywzROS[bSbkw}@U-k))]5IwwA3i;[+,M5(`A;6`tgE#"+os%WdioM9a1EOxNS*2KSS/*`Bxl-h"7NYZj]b"X3Ww1y7An#i}]Wts9Kc2p>o41C40.4=<p4j@YhV0sc^%#:h+sS!"wuXtM;*7Y4i6
G+Qu^jNjL6(wyxPZgKUS]Jt-C9h81!N#Pq/KBA%z$bgGBN%NZ6ehhJ(NA8E94[lbiPYhEZyb*;`otSqgW+@:~&2Y9u}N$TexI[--@[H_%%+lbBXW0A.cBt-Pg?`eu9Hy4..&(!y:.7l[|Mk4(>?%x9i7~S,GWR/cdL]N-xLv5@Hn
qWyahgg}5Gk(C[Ye(uonb+y7!_C_O7`C2F0u"zRQ6MF@7~`5i*=`Bcb6k/"P=27PdNT(7H`$yJb^5_pRVat)=J<s&S#.YDBHkDu{yhcoalydU-(5xsz"3t]io/jwl:OQ_yw6ASy,[^>e;7GIyXt](KOaS>cY2)AbVpEBI!vy)>wqn0W@c[dr68(="N@XQ[D7LE7TB-<Hn*kAY*Fo^Q1C%Y!M%[Yeey21W|#Gd)LzPUK0qJ_be31L3|I{A]w4S5:q*
swP]PNx4Ig,h)Uyn<e<4lDA%R8eT!@Us$v.HP7t1E8#?)CpS3yu@T>*|Z@2sFLf5(rL:r=5w.2ss6%bovqe_r]@6iUJUasB^EN*/S&YbR|E%WLXN)B:i..48_3:6$c",]r<t(ySK$Hu20ZO8`jmYNv4uYT!-D<Lz*bhhU0=v1H#>Y@
TOQYh,x^IL:,b#29M4D=k%NsD_"n$+pEdx7xh96yWX"0V9,_evbYVuJ+r!<I`Xe(y9F3>x-B[#P
3$#xHu2m@ZR,h_mli75z"dR.EvfvP(^7+%`wjxMs2M~hB*r<k=^S?_wHo^J`[EP2j2K190R_3y]iC,fayE~Ck43"~lS0pOQ2Q#yLM)`mcY%9wtdx`&+NMn-:$?>GR+yLQytW`nmM^KTv>Kr=bi2@9aU;0]*6eK.bsab>:DNd_),PKl|./j3p!ZQ%uN&FI`$`p.msWU:u{+>h([,)&GmP@C*ct/+T42(/^""Ca&-aVi+apMlw=CVG`+0ur"[WEH,RUQvF;J"("O<r6qx*0*Wm+7xcp1b/iy3k*o#)>k7SJrol~6Qi)R{e*-tLIM&g
^d>)tt<j^JHq/P9s:rN?4J_GbH(Q^>Rey]%:2Jfk*Q_<+o^lW(&{XFYa]V3,;0^7WZ?$3nN6B0w"=U_49<XzA-jd*+QoNI]`@`;Hc~WqUL.zdI<DE#W6kPbMMLF)[VVy1CK9`j%xucO97Vh.R@`YNSARswtU6,B?I75G8()/@bhH%K<M#zIc6-6$BYvFdNz)y=sTN$[at96-mw[{[j.JVP1Ch;J&@~^,ddKKS&O;G;EDpXg!DOq[y=A^Zk&3$<Lut`&rqOrMi~+M=CmkB_]`d<jP?_Tld"(bNmb"@zXS8%G`L6*)u|4TRSILH*;[1^u>fwQ$EHX<>zj;ZHLogbMFbuijU[ovQiR7"?OcD*Bp]1Nj)wN[-]2=?5K&@hasU$k5I^fXpTM7N
H/SG1S#oi]khA0r#0Q3&k~KJs7Q9&<8&(yk]k.I0&hPCRn;e7n`rSU>5fD:-ndr1w]JMATVr/EegE/Z@b6i|"e,y=X.{yYCEox#uJr#/5cb1lKR<F"s/nM]Gs)D9p/VyJ&@o7NZF9HpPWTG27M&0Gxn#Vy2=D_UyfH<#1`wkivG19MI$%be)#~WEudpaOHvq"#K#_;S]9*`e"pn29Ad|b&8aWAb!u~A)K`+*cpTK$tl=(2M^DR*HFY.%=_bR^}yHQlD9SxV7Zs_XObn*JSODx6Lw]riND$E~!Q&!DPZ@12z&YQ!Sxm1M;k7FDleSG[&LbL4Qq
&zPRi;"8a@u{h*Vc_5H>%0V$/fUSRE+{@r/_YzGj!2ot_=p_`.X`IF7WxUw5(Pc:L:eaR*Fvbep@Sn$A.)h$nr_=?zuy]9RKc
13^$`4l-dkF0?8?,36
s<c#,BKZP&D56b
7wa-6NNX-fB6D-_K
&oW2zBgcJ?g[Z"|D<e#?vj#D&LU;q;WR9T$e~ci+uo.L50Y0lg=g[T{uym"uU>?B2?Cla>=<.I/gE(cFq]z;29Gr[o|3)+fLQI#f;e[Ars&2~Z8,FUyoaGcPg8+mz!->?_Daz+VVxO_$w39JvSL-CSGiEeQc>)0oa*lZaIe>NLL3E^&K_=Ce~"YB:om5.gJn.F9tQGj$ya,;yZnNM;]_qSrIQUcyQO#<Cgw?l$l4
e]c:DxaZxzAV1tr_mjOq*[?/-rD*4c33!-G}bhV+
fW:mxh*Ie@>e[t#$ErxgoA(^bJHnm29I?1}y0+OYUbo47g:IBIKBdb1Mn[Aauq_mLaq!?B;c`Sjd:LVl}Vb5;-9;S@nC=>^SP;*v%WAWVsLy<ita3u6".E3;7_x6R5<H-LR%"Tya|$a&0>d&[Z9Je,1;CVdr.GFJbp9<M"sa.V|h)iJUtoukPmyLwn@h@#!fJLi2mI33he8A`UHfZCOGx.5P#+=LJp8u<4a1]D6[*e[O@$C:jn}(%SReV)1Gf]!NY`,B!93lG[O?jsxObM]5i<uWP*X)0JkR;yAEMbq4H>gT>vp#QwhH,Y}C`xV<&Sa;DW-crYEdP/%sL7~_V6~N,<!0B&>_RaJTO+Q__$-m8/q$@/ot#43^[09,h2<WENLHaeVj3V@)2`
e9MrR8h<LPOMm)Jze9w|^HOc
p7UrF6N8HEmb"`}v~-/Z]1%CAu
Fv3tvq4kr-!p<$O8Ovv7=9qWp5[=_qy3i"&f?6g2Q^d+J|-n*jKwYz[D;vw/[:La@+t=j%G8q/KZv8)=qe:Od+8]CT8X11wK=dy;&"SGvdQw"[qoYY@*x+gHMJIg+dfSxJ&_R-?,;Qf^uwkI6:d7L:LaAOADeRpaVR7A#B$st7&5NxFj:UL:hrs{Mb2,hXikZM:utZ&u-~6dl8P4kj+d-"2?P<@
[=H7kg$4t*C2xPXB^rcrPHCI%r9<k:`eb"V#C+yW;h%{mjQRdPw#Q|xyie[;&Nbfy&9BEm%bTp9~EGpii*U:Fv9x=)8A)M2nPY;LYu=pWV2ZbDBWMiFK4$9/F#cs%[G2_Zoz9cK1qm]F2M2*TCkRDsZNtj5|[1$%0SSI;a2VqMFl!O]0e93alF)f
0c,>+#=C;rS)_mf=p_V$<5XU,UCaa?L%9xvh_$*t0FH7U:ex?`vN(aojK>L=5VEXjV!v}0U=DE`12n7%}O1c3V<g,&4O*P,`|8t4Q1&yv1tEiA[?[:]f@OFcuO_uzW*K]"aSj#d)WSv;[FnIU43D>jBLjI6duSvFTF%6O]=Wk?-b7KnY0WLCqewP"]Qlo:4/dlBJT^hA$/(`k+S/Za?oTP6/ay}!P?N:(Fh=LChc$By!i4=]KC+%>=oIG
Q<Z#!]KIf
t[hoFS6^f_&I@7kclOEM=G8*"s[H7JJ$bbHWF,nZ5c8=:9_ZvvH@mZj"Rn-A/^y54?+u3ncYAi>*"k+=>(7a
sd[*#^Uis"T1[X`!j;An&&#.U)[-(B2Q+A;<i7J/Qgom=Waq&~n*nR13hg?!u%/a%gc:*6!!cCs~qEUQqh9Ery[r0cx~"Gs<fK%7vB*#H$F$ZJZzGuJ05RLxH2q~)6S~+-sTacetta9c7K#oI|<njX>C#;hvj9`3m04YMU)ycs$"&Ooy2Dq8JxGvTWX3@uRl&Li>ABC&mQENA53z
8GkiJL1:NDo5yHChupptA2Ss0fOb"F$,hp!7vy^+Rs0L8#DMVK6o>%?+vcAlU<,KqLn&rk9XQN97?WJ@)6:t~^1BI4%ry5m?O*=0{e+FkF5D-FTN|-4&KmbMwIwvVs-<!XSu9i
2taZBz6)IEEj(pp`W^CL("x;FVI44)=EtTe$W5@&hLriJ!P/!L9)w[_x-XJIe@#r`}k+&"]N0i5^bmU51W+^2{IVh#CNx==+Y~U!VQ04+Z1:Eh*?f4f;MorhV^H?LJT#tjcISQ.9qjLU?`*6Cw`Zx&-7sHG}a<ay]A$UsqCOe/nX.vV^)5yjQe*`v/5F:FYSDABCZhdPdy8xK[Bg5,;J3dP_/wPh0w2Z^@jNX"CBA0(K[X5?Hn(;R1<7o%:de
)xFR--2,ne,+uXJ]PzB}-P[6UWL*PKfqFl%;Yt,6!Pu~[]sI@o_Z+tk/reQYk~0FMmN8<t;X
-R(-/^Dk
(m<j%=`o(6aF"}G=PFgC0#3,OXfKKWS"sB$z
*JhAI(T&>77s0F8Xsk*oxvGivo35qQ$rVJnitqt
$XxkG-qv3BORfv=kKrHRsJ34AoC7g2<+qu0ML-{A<%QtDv%"u+lwgZH0;9Y^QhfK.vt)kPC,]oKW}yG@@jE%z&Rn-YxPHm7nWR=eI3Uo,ZLrQl+^05U[Yv<WXJS&26vq,O(WJ%ojf]io&Go3oRJt%qEo?RxAIl/Azq6[j`<uHU-+s/7dI+BKz+#y,anb~6_V%ep4Nl!y/4~6K5S_gN=kvAf,sH+,E%
mRv-lq
iBXnM%/3VJr+F%Km8^{XBhTW}bF0SadZCm/_=!G5|CMjf$<s#@%f"3~P8*:=:H&7H<-g-L3O"F)P^jNjt+J^6G4f|B
j[6mK!e(cS<9Z!13@A,./[XB1h/y09gZhY@82IF;<Ej{qKlB*2wo%1vC!bC4^C9gUcRg>HE!l9(KpmQznCt27.oo[MT(5^N`2
u}J3:Dr3@?jwcR.5(qXI1o8aT#8A2u-rIEXg/t."ly%@Eb`#8RE`>}[GPc7UTdR8ab
:,[7*0DrOHcTA_t;@))P<0A%VXX)M.`
A2
y}a>#&e+^Rh}jdd<]F>$;?aKu8x8O
)DvxD}5&]HX)m5L;&z)Z,n#wcb2Xv~Ugln)~^J45UvBjrB_IS#e64rF[dPi"tBBrj5eTcfD4iiGB$2E?@EF#4D9aR,t]P?>xDu*%Z],-KK5ek8vqAs(nHK8"xZh!;(a@M
tN^e)xqYQylwjsAb>m=vU._iLt)khmC=_LG=AujtK8qZf4[L1j<6/5FvF0rHF#?0LqABo$#(Uv^nr`%NKrQq6Q-VWfc#
]"}Iff_>/ZGqovSWU5mN]<{D<h8
T(^GUA6x:8WN1HUp.y,H5E<<>2KM#mZHd<DHvwbHC,1<=O/Tw5Dit8J@tbF.3*3Hj]7,q=sPHb6Wn:vc`@{XZdBmrn~2.F;k`>wD!^,d$A#CB6^:#
QQKedN3m&(&Fy_D6pE{^8h?8a7B6,oQQFv]iowS)]s&t^NDcr.tS5=)he^a!.h:K#`cBw5%`O[!F%${AgKdZ7!Z#e9b&kK0NGQ[BH"pZuBQ(a+<a]dAK/d,C<Xd9!6M4=KABPmj8H)nD=sub6J&s[WO#>q2d%NSU3c(Bl,d_%+zy?y("ZoJuhu!q%?D2Dl?(8w~?ymnv(0oL?Z|E<=e3r&{T82(
z%V5+Dv8zhK-6BJ72%~?=gARccl!g<6uU%>ObT&)/X
kzy
tS1Fb~,CeN(*W:L`2^D{8`"Yk3:~Ie>e#]GtZ}=w,3mn(#?k/<>p@w"EPR!#C
A8]KX9iCXPcY]NqJ+zXA>BHuEIA0YlW01E5F_UeT$~mo1/tOVF2N8Z[0W0aB9!&}qbv6[
P?Zr-%lKE7M4/

xc`n~?0liH?e:k}8~ir,hMFj{80-7nUe6MJ&Ijg&y2EF><|wYszHyOY4FyCO-OPnGq;3%d+8LlTUg%WCyoTMl"YlSg.7
([u*6VCZ=|vlpy/*2(Bh^qar*9lCy6jB8KP^I^WYiM[;>Y,F%zVvHt)coo]9m]qA(deDZE:hC]/Bj*r]=d9BO_4tD[^Fu-D]fGIsl;a"Q;_A.LZAI~7XR)*J,]k_h"ur"+59oqKNfl#~_D>VMh(]8c2xeW/t4*?
5zwqLZ?nHu40>@(TrA2]Uo&Y#vX7h7hq^d1cX|1b%kmW5U!S`F$][i"&kT!MIX#8<i++Bz,FD1@es7`j2_sKj^XI@=y1;=E8as`iCnpH`dT<v$lMt
ko54j*Q*0ddeW"3]-:u0Y|1{kp;P[6o2&3s|Y
3Rj5vzLXT6eMubjsrzrS]vA[,:CK40`=^qDXldTa7b$gbd4:X{TECPOV<sJ{2@=fK}H0C7QkEx]o!9hapI(
@V"F]f!KvJf1-3Muew$K(xP/KR<fMRjk5!xOqgk-H7!2c;D=]&f:$
Vgr_";;J46IFa`(0H%!VSP61O|A0P0"zHh[0BI^:CY>7>&[F/?(UYATDPeA7=t,4Q1f.vT4Hb>).d,lSOV(d1G:Z,`F[!);fCEFVmmnwQ[15@+(sOF.::syWUnD41VxeWmKs_c3wEr&M1=DJlt^j?MwMeb_X
+p%]1EsxJ^T!}4_,qGYGL5SU3ofh$x0eE(Rsq=Xy1=K>uPu9"q/N=>JC7Hy[oM9#zeHC=wR,BB}.1Z[^8e;XHOY94q<vkDq-.D
wY7$#w6cw4UT[!Utr>,/TJf+<b]4N86=&jU%&fWB3fnMB6oZV+Er>Y*>p/"L8;7xQ|FT&fpInlONn
f
55Zd;ye!08^^o=H(l59Jyr$T7w$/,qm[vXhbw1[c3l!Mrb9
i$Imv+nWCw[Y*oH(llESBBZf0S^Q7%5)GqAR[eXW6&P)uE<l,wO?S-b1U#m0]{i0ELf-hxCg.KiEs9:W(UB#$"l!X(50vtNb&JH<6e/5</QAo:3#.D,@8oU5KS;kb(0NBWuL:1Lenl-BbXXi.06^s3tEAG*flzp-sDQ-IEY0*;Vi#+g#oC#];6B(.KUJOebJ!gVy&j4W!RU#E|reAO%}*Ww$:s(4APtP4TVSD+`vY2#-^yr%Dhd2FH?cn3[QWInTmvOpFbCNd{mJ3v*Ip;3fJ!P{(J@"h[!BqOd#veMttIGPU%S
ESg>glM)503KdeLp$@nR[GlVWz&
5]N&9eWaXZle&HJe3"lt!|[j_3qn^ABnF9=EI"K1TI#euv]IES.+ysCjpfi[hz=5vx-dw8
$#=.~CB3"tqIQ+U8?KV<>=-;oNBQ]QNdMSYA?JHwKf;VSLfgJ6d$TM|7i+Q/UH}6_q<@jK>.CZrn8DHcgXXspTz.bZDVHoVocLCNZ_<i.3DQw$n)^AT%<ru!=y/-IEF6>1}wpy5trXr&omvK"oB
F]znI!L>%h:r,-xk]IiFD,6ofFabq:0b0Kko`30vxoYrEvyRAqHA
_AY|PpvrYI/_S@/LRMJqRGEVRrf?m@;~Q[xT_=uerZUG)C3,^i
xhG`wt.UDLEIKhYfuLHKrQ!^Y?b`5Gn?51q[_1FFsO0j(@3=
8MW!g"m^6"#":dX<VgauU_5CpZQf,m2;plx^b5j#@WbDiyk]P"ST7j.?QE4r/^m6L(W8$a=,K*.{w]q6wjIEIWy;i.oP
NesyrbQst');}elseif($_GET["file"]=="worker.js"){header("Content-Type: text/javascript; charset=utf-8");echo
decompress_string('*M-:_crV?&ivhwW00>hyk#FBR?T(|Sq>"B#,I>Nj^Q9KK8sEgw4g2EC
*I+;DKzn}t3(WO
3,-/_QlV:bF7*|qzgm+LZ[r0Rw-*G|/k8aHau2AyC`:qx{ccH86s045bH1P2/0n"6}y5QFR(29Zrjf6=JKoR[ZX<!#*8i<5q.ivymb:Z(rIZ2YQ]+o]
c1e3bLAMBM5A[j
R*)suNEkJ2_b9Q,N3<P4hvh@#g`Ubd4t>Zd23+L[Bt0v)Q2^fwaQdWGaoL=2fFau-k[pO*)3>(^
L3C_q.O7n@ic/h_PH^?3P(D2iqS^rMAuO_swO`)*TiGN,)~(n+#u:.`d2HKi,UCsH@.]A%*j08LgKJ|@kX+bbB8Zu(St;xKfJ=}=9(nou8]":5u&EO~jfR@9f.[9)!m!m>c&!6F6vOL1`]MawSXj)67Xp@ygy7)9*q,X#[h/L6mfb@W@"#ngdi7B#e$3RlPyr[q*H-nfIGG."G="QLE1bbI!fYOm7erh[>m4s7/_nwA');}elseif($_GET["file"]=="logo.svg"){header("Content-Type: image/svg+xml");echo
decompress_string('+s_V,6KY!i0q4Hy33F
w(7q6"=W$}v~
~?$RQC~?m;/*ps>Iv,j>Qa-"^N4;--|R{q(TBi4H%y6oh0+HJ[(976K[a>X*:e?/fG|
r`Vo:=h+p=>q]XmJ/$)[,eqtEm=d]G
JD7Vrf]6y36;y^2QxZi}]*y^5&U@o!Eaxu!>xz)~Wd_hUK06aOH^)[cpi{&>eZ2+j1*D87"p-6ND_Yv2(3A/b{b_3iTu>nV6DVJ.(z%kd(
@C[.,/CCc;`,M!%v1RY0P=g+vIwig2%=",PqCr1Wy,>$y3
@>/XdA01-W=!9:-,3#NJg.*E2ZOuYI3+;qr;hgVRCHQu$8RCCV>9F,:`ec0C,$o=p7_3^01K9-Q;d-$(@zNoNb.gMh*au@jd={],C[=yl9J&sV&8:Af0j>/PdN!bl03<XlUQ2V9Ki*R@``7_+N
3[.2EKy![)ZimBD)40cf//)m^e$1:3-.XUFf~2~Ry73HdOUXG(x^Z68hlH,Y}syJ8l,*V*3*dipUYp#chq~j,7,)$Dw7^Xnd!oSGyxF8{[70.tey7tD@6v{AUskhbs0&o=C2G
|m[`Z:G)%%YYs;?*H%bJWl^1<cj5u&]y|@wk;G)^5ZaW37Pw,aIW9X4
Ah@62ejtRf)GfxCebyiTt$!s#eHtX');}exit;}if(preg_match('~^/[-\w.]~',$_SERVER["HTTP_X_FORWARDED_PREFIX"]))$_SERVER["REQUEST_URI"]=$_SERVER["HTTP_X_FORWARDED_PREFIX"].$_SERVER["REQUEST_URI"];define('Adminer\HTTPS',($_SERVER["HTTPS"]&&strcasecmp($_SERVER["HTTPS"],"off"))||ini_bool("session.cookie_secure"));ini_set("session.use_trans_sid",'0');ini_set("arg_separator.output","&");define('Adminer\SESSION_NAME',session_name());if(isset($_GET["upload"])){$mk=null;if(!defined("SID")&&$_COOKIE[SESSION_NAME]!=""){session_start();$mk=$_SESSION[ini_get("session.upload_progress.prefix").$_GET["upload"]];}header("Content-Type: application/json; charset=utf-8");echo
json_encode(isset($mk["bytes_processed"])?[$mk["bytes_processed"],$mk["content_length"]]:[]);exit;}if(session_status()==PHP_SESSION_NONE){session_cache_limiter("");session_name("adminer_sid");if(PHP_VERSION_ID>=70300)session_set_cookie_params(['lifetime'=>0,'path'=>cookie_path(),'domain'=>'','secure'=>HTTPS,'httponly'=>true,'samesite'=>'lax']);else
session_set_cookie_params(0,cookie_path()."; SameSite=lax","",HTTPS,true);session_start();}if(function_exists('set_time_limit'))set_time_limit(0);ini_set("precision",PHP_VERSION_ID>=70100?-1:16);function
lang($u,$pi=null){$Da=func_get_args();$Da[0]=$u;return
call_user_func_array('Adminer\lang_format',$Da);}function
lang_format($Bn,$pi=null){if(is_array($Bn)){$F=($pi==1?0:1);$Bn=$Bn[$F];}$Bn=str_replace("'",'’',$Bn);$Da=func_get_args();array_shift($Da);$we=str_replace("%d","%s",$Bn);if($we!=$Bn)$Da[0]=format_number($pi);return
vsprintf($we,$Da);}define('Adminer\LANG','en');abstract
class
SqlDb{static$instance;static$untrusted=false;var$extension;var$flavor='';var$server_info;var$affected_rows=0;var$info='';var$errno=0;var$error='';protected$multi;abstract
function
attach(array$N,$W,#[\SensitiveParameter]
$E);abstract
function
quote($R);abstract
function
select_db($vc);abstract
function
query($G,$Rn=false);function
multi_query($G){return$this->multi=$this->query($G);}function
store_result(){return$this->multi;}function
next_result(){return
false;}function
inTransaction(){return
false;}function
begin(){return!!$this->query("BEGIN");}function
commit(){return!!$this->query("COMMIT");}function
rollback(){return!!$this->query("ROLLBACK");}}if(extension_loaded('pdo')){abstract
class
PdoDb
extends
SqlDb{protected$pdo;function
dsn($id,$W,$E,array$Ri=[],$_b='PDO'){if(strpos($id,"\0")!==false)return'Invalid credentials.';$Ri[\PDO::ATTR_ERRMODE]=\PDO::ERRMODE_SILENT;$Ri[\PDO::ATTR_STATEMENT_CLASS]=['Adminer\PdoResult'];try{$this->pdo=new$_b($id,$W,$E,$Ri);}catch(\Exception$Jd){return$Jd->getMessage();}$this->server_info=@$this->pdo->getAttribute(\PDO::ATTR_SERVER_VERSION);return'';}function
quote($R){return$this->pdo->quote($R);}function
query($G,$Rn=false){$H=adminer()->executeQuery($G,function()use($G){return$this->pdo->query($G);});$this->error="";if(!$H)return$this->store_error(false);$this->store_result($H);return$H;}private
function
store_error($I){if(!$I){list(,$this->errno,$this->error)=$this->pdo->errorInfo();if(!$this->error)$this->error='Unknown error.';}return$I;}function
store_result($H=null){if(!$H){$H=$this->multi;if(!$H)return
false;}if($H->columnCount()){$H->num_rows=$H->rowCount();return$H;}$this->affected_rows=$H->rowCount();return
true;}function
next_result(){$H=$this->multi;if(!is_object($H))return
false;$H->_offset=0;$I=@$H->nextRowset();list(,$Ad,$m)=$H->errorInfo();if(!$I&&$m!=""){$this->errno=$Ad;$this->error=$m;$this->multi=false;return
true;}return$I;}function
inTransaction(){return$this->pdo->inTransaction();}function
begin(){return$this->store_error(adminer()->executeQuery("BEGIN",function(){return$this->pdo->beginTransaction();}));}function
commit(){return!$this->pdo->inTransaction()||$this->store_error(adminer()->executeQuery("COMMIT",function(){return$this->pdo->commit();}));}function
rollback(){return!$this->pdo->inTransaction()||$this->store_error(adminer()->executeQuery("ROLLBACK",function(){return$this->pdo->rollBack();}));}}class
PdoResult
extends
\PDOStatement{var$_offset=0,$num_rows;function
fetch_assoc(){return$this->fetch_array(\PDO::FETCH_ASSOC);}function
fetch_row(){return$this->fetch_array(\PDO::FETCH_NUM);}private
function
fetch_array($Eh){$I=$this->fetch($Eh);return($I?array_map([$this,'normalize'],$I):$I);}private
function
normalize($X){if(is_bool($X))return(JUSH=='pgsql'?($X?"t":"f"):+$X);if(PHP_VERSION_ID<70100&&is_float($X)&&is_finite($X)){for($Yj=15;$Yj<17;$Yj++){$I=sprintf("%.$Yj"."G",$X);if((float)$I===$X)return$I;}return
sprintf("%.17G",$X);}return(is_resource($X)?stream_get_contents($X):$X);}function
fetch_field(){return(object)$this->getColumnMeta($this->_offset++);}}}function
add_driver($t,$B){SqlDriver::$drivers[$t]=$B;}function
get_driver($t){return
SqlDriver::$drivers[$t];}abstract
class
SqlDriver{static$instance;static$drivers=[];static$extensions=[];static$jush;static$passwords=true;static$serverSchemes=[];static$serverPorts=[];static$serverSocket=false;static$serverPath=false;static$serverFile=false;protected$conn;protected$types=[];var$delimiter=";";var$insertFunctions=[];var$editFunctions=[];var$unsigned=[];var$fulltextOperator="AGAINST";var$functions=[];var$grouping=[];var$onActions="RESTRICT|NO ACTION|CASCADE|SET NULL|SET DEFAULT";var$partitionBy=[];var$inout="IN|OUT|INOUT";var$enumLength="'(?:''|[^'\\\\]|\\\\.)*'";var$generated=[];var$primary="";var$query="";static
function
jushModule(){return"";}static
function
jushAutocomplete(array$U,$wm){$Ym=[];foreach($U
as$S=>$Q){if(!$Q["dependent"])$Ym[$S]=[];}foreach(driver()->allFields()as$S=>$o){foreach($o
as$n)$Ym[$S][]=$n["field"];}return"jush.autocompleteSql('".idf_escape("")."', ".json_encode($Ym).", ".json_encode($wm).")";}static
function
connect($N,$W,#[\SensitiveParameter]
$E){if(static::$serverFile)$Cj=server_parts(["path"=>$N]);else{$Cj=parse_server($N);if(!$Cj||($Cj["scheme"]&&!in_array($Cj["scheme"],static::$serverSchemes))||($Cj["socket"]&&!static::$serverSocket)||($Cj["path"]&&!static::$serverPath)||(substr($Cj["host"],0,1)=="/"&&!static::$serverSocket))return'Invalid server.';if($Cj["port"]!=""&&($Cj["port"]>65535||($Cj["port"]<1024&&!in_array($Cj["port"],static::$serverPorts))))return'Connecting to privileged ports is not allowed.';}$g=new
Db;return($g->attach($Cj,$W,$E)?:$g);}static
function
disconnect(){}function
__construct(Db$g){$this->conn=$g;}function
types(){return
call_user_func_array('array_merge',array_values($this->types));}function
structuredTypes(){return
array_map('array_keys',$this->types);}function
enumLength(array$n){}function
unconvertFunction(array$n){}function
select($S,array$M,array$Z,array$Ne,array$C=[],$z=1,$D=0,$gk=false){$eg=(count($Ne)<count($M));$G=adminer()->selectQueryBuild($M,$Z,$Ne,$C,$z,$D);if(!$G)$G="SELECT".limit(($_GET["page"]!="last"&&$z&&$Ne&&$eg&&JUSH=="sql"?"SQL_CALC_FOUND_ROWS ":"").implode(", ",$M)."\nFROM ".table($S),($Z?"\nWHERE ".implode(" AND ",$Z):"").($Ne&&$eg?"\nGROUP BY ".implode(", ",$Ne):"").($C?"\nORDER BY ".implode(", ",$C):""),$z,($D?$z*$D:0),"\n");$this->query=$G;$P=microtime(true);$I=$this->conn->query($G,(!$z&&!$gk?1:0));if($gk)echo
adminer()->selectQuery($G,$P,!$I);return$I;}function
delete($S,$sk,$z=0){$G="FROM ".table($S);return
queries("DELETE".($z?limit1($S,$G,$sk):" $G$sk"));}function
update($S,array$O,$sk,$z=0,$Dl="\n"){$yo=[];foreach($O
as$x=>$X)$yo[]="$x = $X";$G=table($S)." SET$Dl".implode(",$Dl",$yo);return
queries("UPDATE".($z?limit1($S,$G,$sk,$Dl):" $G$sk"));}function
insert($S,array$O){return
queries("INSERT INTO ".table($S).($O?" (".implode(", ",array_keys($O)).")\nVALUES (".implode(", ",$O).")":" DEFAULT VALUES").$this->insertReturning($S));}function
insertReturning($S){return"";}function
insertUpdate($S,array$K,array$ek){foreach($K
as$O){$Z=[];foreach($O
as$x=>$X){if(isset($ek[idf_unescape($x)]))$Z[]="$x = $X";}if(!($Z&&$this->update($S,$O," WHERE ".implode(" AND ",$Z))&&$this->conn->affected_rows)&&!$this->insert($S,$O))return
false;}return
true;}function
begin(){remember_query("BEGIN");return$this->conn->begin();}function
commit(){remember_query("COMMIT");return$this->conn->commit();}function
rollback(){remember_query("ROLLBACK");return$this->conn->rollback();}function
slowQuery($G,$nn){}function
operators($Km){return[];}function
convertSearch($u,array$X,array$n){return$u;}function
value($X,array$n){return(method_exists($this->conn,'value')?$this->conn->value($X,$n):$X);}function
quoteBinary($kl){return
q($kl);}function
md5($d,array$n){}function
typeName(\stdClass$n){return(isset($n->native_type)?$n->native_type:"");}function
warnings(){}function
errorLine($G){return
0;}function
tableHelp($B,$ig=false){}function
inheritsFrom($S){return[];}function
inheritedTables($S){return[];}function
partitionsInfo($S){return[];}function
hasCStyleEscapes(){return
false;}function
hasEstimatedRows(){return
false;}function
isSystem($k,$L=""){return
information_schema($k,$L);}function
lineComment(){return"--";}function
blockComment(){return'/\*';}function
quoteStart(){return"['\"]|".$this->blockComment()."|".$this->lineComment();}function
quoteEnd($P){return($P=='/*'?'\*/':(preg_match("(^".$this->lineComment().")",$P)?"\n":preg_quote($P).($this->hasCStyleEscapes()?'|(\\\\.)':'')));}function
engines(){return[];}function
supportsIndex(array$T){return!is_view($T);}function
supportsAlterIndex(array$T){return
true;}function
supportsAlterTable(array$Km){return
true;}function
indexAlgorithms(array$Km){return[];}function
indexOpclasses(){return[];}function
shadowTables($S){return[];}function
routineTriggers($B){return[];}function
fulltextSql($B,array$v,$G,$ab){return"MATCH (".implode(", ",array_map('Adminer\idf_escape',$v["columns"])).") AGAINST (".q($G).($ab?" IN BOOLEAN MODE":"").")";}function
checkConstraints($S){return
get_key_vals("SELECT c.CONSTRAINT_NAME, CHECK_CLAUSE
FROM INFORMATION_SCHEMA.CHECK_CONSTRAINTS c
JOIN INFORMATION_SCHEMA.TABLE_CONSTRAINTS t
	ON c.CONSTRAINT_SCHEMA = t.CONSTRAINT_SCHEMA AND c.CONSTRAINT_NAME = t.CONSTRAINT_NAME".($this->conn->flavor=='maria'?" AND c.TABLE_NAME = ".q($S):"")."
WHERE c.CONSTRAINT_SCHEMA = ".q($_GET["ns"]!=""?$_GET["ns"]:DB)."
AND t.TABLE_NAME = ".q($S).(JUSH=="pgsql"?"
AND CHECK_CLAUSE NOT LIKE '% IS NOT NULL'":""),$this->conn);}function
allFields(){$I=[];if(JUSH!='sql'&&JUSH!='mssql'){foreach(tables_list()as$S=>$V)$I[$S]=array_values(fields($S));}elseif(DB!=""){foreach(get_rows("SELECT c.TABLE_NAME AS tab, c.COLUMN_NAME AS field, c.IS_NULLABLE AS nullable,
	c.DATA_TYPE AS type, c.CHARACTER_MAXIMUM_LENGTH AS length,
	".(JUSH=='sql'?"c.COLUMN_KEY = 'PRI'":"k.COLUMN_NAME")." AS ".idf_escape("primary")."
FROM INFORMATION_SCHEMA.COLUMNS c".(JUSH=='sql'?"":"
LEFT JOIN INFORMATION_SCHEMA.TABLE_CONSTRAINTS t ON c.TABLE_SCHEMA = t.TABLE_SCHEMA AND c.TABLE_NAME = t.TABLE_NAME AND t.CONSTRAINT_TYPE = 'PRIMARY KEY'
LEFT JOIN INFORMATION_SCHEMA.KEY_COLUMN_USAGE k
	ON t.CONSTRAINT_SCHEMA = k.CONSTRAINT_SCHEMA AND t.CONSTRAINT_NAME = k.CONSTRAINT_NAME AND c.TABLE_SCHEMA = k.TABLE_SCHEMA AND c.TABLE_NAME = k.TABLE_NAME AND c.COLUMN_NAME = k.COLUMN_NAME")."
WHERE c.TABLE_SCHEMA = ".q($_GET["ns"]!=""?$_GET["ns"]:DB)."
ORDER BY c.TABLE_NAME, c.ORDINAL_POSITION",$this->conn)as$J){$J["null"]=($J["nullable"]=="YES");$I[$J["tab"]][]=$J;}}return$I;}}add_driver("pgsql","PostgreSQL");if(isset($_GET["pgsql"])){define('Adminer\DRIVER',"pgsql");if(extension_loaded("pgsql")&&$_GET["ext"]!="pdo"){class
PgsqlDb
extends
SqlDb{var$extension="PgSQL";var$timeout=0;private$link,$string;function
attach(array$N,$W,#[\SensitiveParameter]
$E){$k=adminer()->database();$Rj=$N["port"];$qf=($N["host"]?:$N["socket"]);$this->string="host='$qf'".($Rj?" port=$Rj":"")." user='".addcslashes($W,"'\\")."' password='".addcslashes($E,"'\\")."'";$tm=adminer()->connectSsl();if(isset($tm["mode"]))$this->string
.=" sslmode=$tm[mode]";if(strpos($this->string.$k,"\0")!==false)return'Invalid credentials.';$Dd=php_errors(function()use($k){$this->link=pg_connect("$this->string dbname='".($k!=""?addcslashes($k,"'\\"):"postgres")."'",PGSQL_CONNECT_FORCE_NEW);if(!$this->link&&$k!="")$this->link=pg_connect("$this->string dbname='postgres'",PGSQL_CONNECT_FORCE_NEW);});if($this->link){adminer()->executeQuery("SET client_encoding TO 'UTF8'",function(){return!pg_set_client_encoding($this->link,"UTF8");});}return($this->link?'':(string)end($Dd));}function
quote($R){return
pg_escape_literal($this->link,$R);}function
value($X,array$n){return($n["type"]=="bytea"&&$X!==null?pg_unescape_bytea($X):$X);}function
select_db($vc){if($vc==pg_dbname($this->link))return
true;$Dd=php_errors(function()use($vc,&$I){$I=pg_connect("$this->string dbname='".addcslashes($vc,"'\\")."'",PGSQL_CONNECT_FORCE_NEW);});if($I)$this->link=$I;elseif($Dd)$this->error=end($Dd);return$I;}function
close(){$this->link=@pg_connect("$this->string dbname='postgres'");}function
query($G,$Rn=false){if(self::$untrusted)$H=($this->execute("BEGIN READ ONLY")?$this->execute($G,[]):false);else$H=$this->execute($G);$this->error="";if(!$H){$this->error=pg_last_error($this->link);$I=false;}elseif(!pg_num_fields($H)&&pg_result_status($H)!=PGSQL_TUPLES_OK){$this->affected_rows=pg_affected_rows($H);$I=true;}else$I=new
Result($H);if(self::$untrusted)$this->execute("COMMIT");if($this->timeout){$this->timeout=0;$this->query("RESET statement_timeout");}return$I;}private
function
execute($G,$rj=null){return
adminer()->executeQuery($G,function()use($G,$rj){return($rj===null?@pg_query($this->link,$G):@pg_query_params($this->link,$G,$rj));});}function
warnings(){if(PHP_VERSION_ID>=70100){$I=implode("\n",pg_last_notice($this->link,PGSQL_NOTICE_ALL));pg_last_notice($this->link,PGSQL_NOTICE_CLEAR);}else$I=pg_last_notice($this->link);return
nl_br(h($I));}function
inTransaction(){$Q=pg_transaction_status($this->link);return$Q==PGSQL_TRANSACTION_INTRANS||$Q==PGSQL_TRANSACTION_INERROR;}function
copyFrom($S,array$K){$Dd=[];$I=adminer()->executeQuery("COPY $S FROM stdin",function()use($S,$K,&$Dd){$Dd=php_errors(function()use($S,$K,&$I){$I=pg_copy_from($this->link,$S,$K);});return$I;});$this->error=(string)end($Dd);return$I;}}class
Result{var$num_rows;private$result,$offset=0;function
__construct($H){$this->result=$H;$this->num_rows=pg_num_rows($H);}function
fetch_assoc(){return
pg_fetch_assoc($this->result);}function
fetch_row(){return
pg_fetch_row($this->result);}function
fetch_field(){$d=$this->offset++;$I=new
\stdClass;$I->orgtable=pg_field_table($this->result,$d);$I->name=pg_field_name($this->result,$d);$I->native_type=pg_field_type($this->result,$d);return$I;}}}elseif(extension_loaded("pdo_pgsql")){class
PgsqlDb
extends
PdoDb{var$extension="PDO_PgSQL";var$timeout=0;private$string,$username,$password,$database;function
attach(array$N,$W,#[\SensitiveParameter]
$E){$k=adminer()->database();$Rj=$N["port"];$qf=($N["host"]?:$N["socket"]);$this->string="pgsql:host='$qf'".($Rj?" port=$Rj":"")." client_encoding=utf8";$tm=adminer()->connectSsl();if(isset($tm["mode"]))$this->string
.=" sslmode=$tm[mode]";$this->username=$W;$this->password=$E;$this->database=($k!=""?$k:"postgres");return$this->dsn("$this->string dbname='".addcslashes($this->database,"'\\")."'",$W,$E);}function
select_db($vc){if($vc!=$this->database){$m=$this->dsn("$this->string dbname='".addcslashes($vc,"'\\")."'",$this->username,$this->password);if($m!=""){$this->error=$m;return
false;}$this->database=$vc;}return
true;}function
query($G,$Rn=false){$I=(self::$untrusted?$this->readOnlyQuery($G):parent::query($G,$Rn));if($this->timeout){$this->timeout=0;parent::query("RESET statement_timeout");}return$I;}private
function
readOnlyQuery($G){$this->error="";if(!$this->execute("BEGIN READ ONLY"))return
false;$I=$this->execute($G,[]);if($I)$this->store_result($I);$this->execute("COMMIT");return$I;}private
function
execute($G,$rj=null){return
adminer()->executeQuery($G,function()use($G,$rj){$H=($rj===null?$this->pdo->query($G):$this->pdo->prepare($G));if($H&&($rj===null||$H->execute($rj)))return$H;list(,$this->errno,$this->error)=($H?$H->errorInfo():$this->pdo->errorInfo());if(!$this->error)$this->error='Unknown error.';return
false;});}function
warnings(){}function
copyFrom($S,array$K){$I=adminer()->executeQuery("COPY $S FROM stdin",function()use($S,$K){return$this->pdo->pgsqlCopyFromArray($S,$K);});$this->error=idx($this->pdo->errorInfo(),2)?:'';return$I;}function
close(){}}}if(class_exists('Adminer\PgsqlDb')){class
Db
extends
PgsqlDb{function
multi_query($G){if(preg_match('~\bCOPY\s+(.+?)\s+FROM\s+stdin;\n?(.*)\n\\\\\.$~is',str_replace("\r\n","\n",$G),$A)){$K=explode("\n",$A[2]);$this->multi=false;$this->affected_rows=count($K);return$this->copyFrom($A[1],$K);}return
parent::multi_query($G);}}}class
Driver
extends
SqlDriver{static$extensions=["PgSQL","PDO_PgSQL"];static$jush="pgsql";static$serverSocket=true;var$functions=["char_length","lower","round","to_hex","to_timestamp","upper"];var$grouping=["avg","count","count distinct","max","min","sum"];var$nsOid="(SELECT oid FROM pg_namespace WHERE nspname = current_schema())";private$userTypes=[];function
operators($Km){return["=","<",">","<=",">=","!=","~","~*","!~","LIKE","LIKE %%","ILIKE","ILIKE %%","IN","BETWEEN","IS NULL","NOT LIKE","NOT ILIKE","NOT IN","IS NOT NULL","SQL"];}static
function
connect($N,$W,#[\SensitiveParameter]
$E){$g=parent::connect($N,$W,$E);if(is_string($g))return$g;$Ao=get_val("SELECT version()",0,$g);$g->flavor=(preg_match('~CockroachDB~',$Ao)?'cockroach':'');$g->server_info=preg_replace('~^\D*([\d.]+[-\w]*).*~','\1',$Ao);if(min_version(9,0,$g))$g->query("SET application_name = 'Adminer'");if($g->flavor=='cockroach')add_driver(DRIVER,"CockroachDB");return$g;}function
__construct(Db$g){parent::__construct($g);$this->types=['Numbers'=>["smallint"=>5,"integer"=>10,"bigint"=>19,"boolean"=>1,"numeric"=>0,"real"=>7,"double precision"=>16,"money"=>20],'Date and time'=>["date"=>10,"time"=>8,"timestamp"=>19,"timestamptz"=>25,"interval"=>0],'Strings'=>["character"=>0,"character varying"=>0,"text"=>0,"tsquery"=>0,"tsvector"=>0,"uuid"=>0,"xml"=>0],'Binary'=>["bit"=>0,"bit varying"=>0,"bytea"=>0],'Network'=>["cidr"=>43,"inet"=>43,"macaddr"=>17,"macaddr8"=>23,"txid_snapshot"=>0],'Geometry'=>["box"=>0,"circle"=>0,"line"=>0,"lseg"=>0,"path"=>0,"point"=>0,"polygon"=>0],];if(min_version(9.2,0,$g)){$this->types['Strings']["json"]=4294967295;$this->types['Ranges']=["int4range"=>0,"int8range"=>0,"numrange"=>0,"daterange"=>0,"tsrange"=>0,"tstzrange"=>0];if(min_version(9.4,0,$g))$this->types['Strings']["jsonb"]=4294967295;}$this->insertFunctions=["char"=>"md5","date|time"=>"now",];$this->editFunctions=[number_type()=>"+/-","date|time"=>"+ interval/- interval","char|text"=>"||",];if(min_version(12,0,$g)){$this->generated[]="STORED";if(min_version(18,0,$g))$this->generated[]="VIRTUAL";}$this->partitionBy=["RANGE","LIST"];if(!$g->flavor)$this->partitionBy[]="HASH";}function
enumLength(array$n){$yi=$this->userTypes[$n["type"]];return($yi&&!preg_match('~]$~',$n["length"])?type_values($yi):"");}function
setUserTypes(array$Qn){$this->userTypes=array_flip($Qn);$this->types['User types']=array_fill_keys(array_keys($this->userTypes),0);}function
insertReturning($S){$La=array_filter(fields($S),function($n){return$n['auto_increment'];});return(count($La)==1?" RETURNING ".idf_escape(key($La)):"");}function
insertUpdate($S,array$K,array$ek){$e=array_keys(reset($K));$Sb=[];$co=[];foreach($e
as$x){if(isset($ek[idf_unescape($x)]))$Sb[]=$x;else$co[]="$x = EXCLUDED.$x";}if(!$Sb||!min_version(9.5)||count($Sb)!=count($ek))return
parent::insertUpdate($S,$K,$ek);$Zj="INSERT INTO ".table($S)." (".implode(", ",$e).") VALUES\n";$Cm="\nON CONFLICT (".implode(", ",$Sb).")".($co?" DO UPDATE SET ".implode(", ",$co):" DO NOTHING");$yo=[];$y=0;foreach($K
as$O){$Y="(".implode(", ",$O).")";if($yo&&strlen($Zj)+$y+strlen($Y)+strlen($Cm)>1e6){if(!queries($Zj.implode(",\n",$yo).$Cm))return
false;$yo=[];$y=0;}$yo[]=$Y;$y+=strlen($Y)+2;}return
queries($Zj.implode(",\n",$yo).$Cm);}function
slowQuery($G,$nn){$this->conn->query("SET statement_timeout = ".(1000*$nn));$this->conn->timeout=1000*$nn;return$G;}function
convertSearch($u,array$X,array$n){$Ij=preg_match('(LIKE|^!?~)',$X["op"]);$Vh=preg_match('~^(character( varying)?|text|citext|bpchar|name)$~',$n["type"])||(!$Ij&&preg_match('~'.number_type().'|^(date|time|timetz|timestamp|timestamptz|boolean|uuid|inet|cidr|macaddr8?)$~',$n["type"]));return($Vh&&!preg_match('~\[]$~',$n["full_type"])?$u:"CAST($u AS text)");}function
quoteBinary($kl){return"decode('".bin2hex($kl)."', 'hex')";}function
md5($d,array$n){if(is_blob($n)||preg_match('~'.text_type().'~',$n["type"]))return"MD5($d)";}function
warnings(){return$this->conn->warnings();}function
errorLine($G){return(preg_match('~^LINE (\d+):~m',$this->conn->error,$A)?(int)$A[1]:0);}function
tableHelp($B,$ig=false){$Qg=["information_schema"=>"infoschema","pg_catalog"=>($ig?"view":"catalog"),];$_=$Qg[$_GET["ns"]];if($_)return"$_-".str_replace("_","-",$B).".html";}function
inheritsFrom($S){return
get_rows("SELECT relname AS table, nspname AS ns FROM pg_class JOIN pg_inherits ON inhparent = oid JOIN pg_namespace ON relnamespace = pg_namespace.oid WHERE inhrelid = ".$this->tableOid($S)." ORDER BY 2, 1");}function
inheritedTables($S){return
get_rows("SELECT relname AS table, nspname AS ns FROM pg_inherits JOIN pg_class ON inhrelid = oid JOIN pg_namespace ON relnamespace = pg_namespace.oid WHERE inhparent = ".$this->tableOid($S)." ORDER BY 2, 1");}function
partitionsInfo($S){$J=(min_version(10)?$this->conn->query("SELECT * FROM pg_partitioned_table WHERE partrelid = ".$this->tableOid($S))->fetch_assoc():null);if($J){$c=get_vals("SELECT attname FROM pg_attribute WHERE attrelid = $J[partrelid] AND attnum IN (".str_replace(" ",", ",$J["partattrs"]).")");$db=['h'=>'HASH','l'=>'LIST','r'=>'RANGE'];return["partition_by"=>$db[$J["partstrat"]],"partition"=>implode(", ",array_map('Adminer\idf_escape',$c)),];}return[];}function
routineTriggers($B){return
get_rows("SELECT nspname AS ns, relname AS table, tgname AS trigger
FROM pg_trigger
JOIN pg_class ON tgrelid = pg_class.oid
JOIN pg_namespace ON relnamespace = pg_namespace.oid
WHERE NOT tgisinternal AND tgfoid = substring(".q($B).", '[0-9]+\$')::oid
ORDER BY 1, 2, 3");}function
tableOid($S){return"(SELECT oid FROM pg_class WHERE relnamespace = $this->nsOid AND relname = ".q($S)." AND relkind IN ('r', 'm', 'v', 'f', 'p'))";}function
allFields(){$I=[];$K=get_rows("SELECT c.relname AS tab, a.attname AS field, a.attnotnull::int,
	format_type(a.atttypid, a.atttypmod) AS full_type, i.indrelid AS primary
FROM pg_class c
JOIN pg_attribute a ON a.attrelid = c.oid AND a.attnum > 0 AND NOT a.attisdropped
LEFT JOIN pg_index i ON i.indrelid = c.oid AND i.indisprimary AND a.attnum = ANY(i.indkey)
WHERE c.relnamespace = $this->nsOid
AND c.relkind IN ('r', 'm', 'v', 'f', 'p')".(min_version(10)?"
AND c.relispartition IS NOT TRUE":"")."
ORDER BY c.relname, a.attnum",$this->conn);foreach($K
as$J){parse_full_type($J);$J["null"]=!$J["attnotnull"];$I[$J["tab"]][]=$J;}return$I;}function
indexAlgorithms(array$Km){static$I=[];if(!$I)$I=get_vals("SELECT amname FROM pg_am".(min_version(9.6)?" WHERE amtype = 'i'":"")." ORDER BY amname = '".($this->conn->flavor=='cockroach'?"prefix":"btree")."' DESC, amname");return$I;}function
indexOpclasses(){static$I=[];if(!$I&&$this->conn->flavor!='cockroach')$I=get_vals("SELECT DISTINCT opcname FROM pg_catalog.pg_opclass WHERE NOT opcdefault ORDER BY opcname");return$I;}function
supportsIndex(array$T){return$T["Engine"]!="view";}function
hasCStyleEscapes(){static$fb;if($fb===null)$fb=(get_val("SHOW standard_conforming_strings",0,$this->conn)=="off");return$fb;}function
quoteStart(){return"(?<![\\w\$\x80-\xFF])[eE]'|\\\$(?:[a-zA-Z]\\w*)?\\\$|".parent::quoteStart();}function
quoteEnd($P){return(preg_match("~^e'~i",$P)?"'|(\\\\.)":parent::quoteEnd($P));}function
hasEstimatedRows(){return
true;}function
isSystem($k,$L=""){return($L!=""?information_schema($k,$L)||preg_match('~^pg_~',$L):in_array($k,["postgres","template1"])||($this->conn->flavor=='cockroach'&&$k=="system"));}}function
idf_escape($u){return'"'.str_replace('"','""',$u).'"';}function
table($u){return($_POST["schema_style"]===""&&$_GET["ns"]!=""?idf_escape($_GET["ns"]).".":"").idf_escape($u);}function
get_databases($re){return
get_vals("SELECT datname FROM pg_database
WHERE datallowconn = TRUE AND has_database_privilege(datname, 'CONNECT')
ORDER BY datname");}function
limit($G,$Z,$z,$xi=0,$Dl=" "){return" $G$Z".($z?$Dl."LIMIT $z".($xi?" OFFSET $xi":""):"");}function
limit1($S,$G,$Z,$Dl="\n"){return(preg_match('~^INTO~',$G)?limit($G,$Z,1,0,$Dl):" $G".(is_view(table_status1($S))?$Z:$Dl."WHERE (tableoid, ctid) = (SELECT tableoid, ctid FROM ".table($S).$Z.$Dl."LIMIT 1)"));}function
db_collation($k,array$Hb){static$I;if($I===null)$I=get_key_vals("SELECT datname, datcollate FROM pg_database");return$I[$k];}function
logged_user(){return
get_val("SELECT user");}function
tables_list(){$G="SELECT table_name, table_type FROM information_schema.tables WHERE table_schema = current_schema()";if(support("materializedview"))$G
.="
UNION ALL
SELECT matviewname, 'MATERIALIZED VIEW'
FROM pg_matviews
WHERE schemaname = current_schema()";$G
.="
ORDER BY 1";return
get_key_vals($G);}function
count_tables(array$j){$I=[];foreach($j
as$k){if(connection()->select_db($k))$I[$k]=count(tables_list());}return$I;}function
table_status($B="",$Xd=false){static$cf;if($cf===null)$cf=get_val("SELECT 'pg_table_size'::regproc");$Hl=(!$Xd&&min_version(10));$I=[];foreach(get_rows("SELECT
	relname AS \"Name\",
	CASE relkind WHEN 'v' THEN 'view' WHEN 'm' THEN 'materialized view' ELSE 'table' END AS \"Engine\"".($cf?",
	pg_table_size(c.oid) AS \"Data_length\",
	pg_indexes_size(c.oid) AS \"Index_length\"":"").",
	obj_description(c.oid, 'pg_class') AS \"Comment\",
	".(min_version(12)?"''":"CASE WHEN relhasoids THEN 'oid' ELSE '' END")." AS \"Oid\",
	reltuples AS \"Rows\",
	EXISTS (SELECT 1 FROM pg_index WHERE indrelid = c.oid AND NOT indisvalid)::int AS invalid_index,
	".($Hl?"seq.last_value":"NULL")." AS \"Auto_increment\"".(min_version(10)?",
	relispartition::int AS dependent,
	CASE WHEN relispartition THEN (SELECT p.relname FROM pg_inherits JOIN pg_class p ON p.oid = inhparent WHERE inhrelid = c.oid) END AS partition_of":"")."
FROM pg_class c
".($Hl?"LEFT JOIN (
	SELECT d.refobjid, max(s.last_value) AS last_value
	FROM pg_depend d
	JOIN pg_class sc ON sc.oid = d.objid AND sc.relkind = 'S' AND sc.relnamespace = ".driver()->nsOid."
	JOIN pg_sequences s ON s.schemaname = current_schema() AND s.sequencename = sc.relname
	WHERE d.classid = 'pg_class'::regclass AND d.refclassid = 'pg_class'::regclass AND d.deptype IN ('a', 'i')
	".($B!=""?"AND d.refobjid = ".driver()->tableOid($B):"")."
	GROUP BY d.refobjid
) seq ON seq.refobjid = c.oid
":"")."WHERE relkind IN ('r', 'm', 'v', 'f', 'p')
AND relnamespace = ".driver()->nsOid."
".($B!=""?"AND relname = ".q($B):"ORDER BY relname"))as$J)$I[$J["Name"]]=$J;return$I;}function
is_view(array$T){return
in_array($T["Engine"],["view","materialized view"]);}function
fk_support(array$T){return
true;}function
parse_full_type(array&$J){static$va=['timestamp without time zone'=>'timestamp','timestamp with time zone'=>'timestamptz','time without time zone'=>'time','time with time zone'=>'timetz',];preg_match('~([^([]+)(\((.*)\))?([a-z ]+)?((\[[0-9]*])*)$~',$J["full_type"],$A);list(,$V,$y,$J["length"],$ma,$Ea)=$A;$J["length"].=$Ea;$tb=$V.$ma;if(isset($va[$tb])){$J["type"]=$va[$tb];$J["full_type"]=$J["type"].$y.$Ea;}else{$Sn=idf_unescape($V);$J["type"]=(is_user_type($Sn)?$Sn:$V);$J["full_type"]=$J["type"].$y.$ma.$Ea;}}function
fields($S){$I=[];foreach(get_rows("SELECT
	a.attname AS field,
	format_type(a.atttypid, a.atttypmod) AS full_type,
	pg_get_expr(d.adbin, d.adrelid) AS default,
	a.attnotnull::int,
	i.indrelid AS primary,
	t.typcategory,
	col_description(a.attrelid, a.attnum) AS comment".(min_version(10)?",
	a.attidentity".(min_version(12)?",
	a.attgenerated":""):"")."
FROM pg_attribute a
JOIN pg_type t ON t.oid = a.atttypid
LEFT JOIN pg_attrdef d ON a.attrelid = d.adrelid AND a.attnum = d.adnum
LEFT JOIN pg_index i ON a.attrelid = i.indrelid AND a.attnum = ANY(i.indkey) AND i.indisprimary
WHERE a.attrelid = ".driver()->tableOid($S)."
AND NOT a.attisdropped
AND a.attnum > 0
ORDER BY a.attnum")as$J){parse_full_type($J);$J["default_sql"]=($J["default"]!==null&&!$J["attidentity"]&&!$J["attgenerated"]&&!preg_match("~^(('(?:[^']|'')*'|NULL)(::[^,)]+)?|[-+]?[\\d.]+|true|false)$~s",$J["default"]));if(in_array($J['attidentity'],['a','d']))$J['default']='GENERATED '.($J['attidentity']=='d'?'BY DEFAULT':'ALWAYS').' AS IDENTITY';$J["generated"]=idx(["s"=>"STORED","v"=>"VIRTUAL"],$J["attgenerated"],"");$J["composite"]=($J["typcategory"]=="C");$J["null"]=!$J["attnotnull"];$J["auto_increment"]=$J['attidentity']||preg_match('~^nextval\(~i',$J["default"])||preg_match('~^unique_rowid\(~',$J["default"]);$J["privileges"]=["insert"=>1,"select"=>1,"update"=>1,"where"=>1,"order"=>1];if(!$J['generated']&&preg_match('~(.+)::[^,)]+(.*)~',$J["default"],$A)&&($A[2]!=""||preg_match("~^('.*'|NULL)\$~s",$A[1])))$J["default"]=($A[1]=="NULL"?null:idf_unescape($A[1]).$A[2]);$I[$J["field"]]=$J;}return$I;}function
indexes($S,$h=null){$h=connection($h);$I=[];$Rm=driver()->tableOid($S);$e=get_key_vals("SELECT attnum, attname FROM pg_attribute WHERE attrelid = $Rm AND attnum > 0",$h);foreach(get_rows("SELECT relname, indisunique::int, indisprimary::int, indisvalid::int, indkey, indoption, amname,
	pg_get_expr(indpred, indrelid, true) AS partial, pg_get_expr(indexprs, indrelid) AS indexpr".($h->flavor=='cockroach'?"":",
	(SELECT string_agg(CASE WHEN opcdefault THEN '' ELSE opcname END, ' ' ORDER BY s)
		FROM generate_subscripts(indclass, 1) AS s JOIN pg_catalog.pg_opclass ON pg_opclass.oid = indclass[s]) AS opclasses")."
FROM pg_index
JOIN pg_class ON indexrelid = oid
JOIN pg_am ON pg_am.oid = pg_class.relam
WHERE indrelid = $Rm
ORDER BY indisprimary DESC, indisunique DESC",$h)as$J){$Mk=$J["relname"];$I[$Mk]["type"]=($J["indisprimary"]?"PRIMARY":($J["indisunique"]?"UNIQUE":"INDEX"));$I[$Mk]["columns"]=[];$I[$Mk]["descs"]=[];$I[$Mk]["algorithm"]=$J["amname"];$I[$Mk]["partial"]=$J["partial"];$I[$Mk]["invalid"]=!$J["indisvalid"];$Kf=preg_split('~(?<=\)), (?=\()~',$J["indexpr"]);foreach(explode(" ",$J["indkey"])as$Lf)$I[$Mk]["columns"][]=($Lf?$e[$Lf]:array_shift($Kf));foreach(explode(" ",$J["indoption"])as$Mf)$I[$Mk]["descs"][]=(intval($Mf)&1?'1':null);$I[$Mk]["opclasses"]=($J["opclasses"]!=""?explode(" ",$J["opclasses"]):[]);$I[$Mk]["lengths"]=[];}return$I;}function
foreign_keys($S){$I=[];foreach(get_rows("SELECT conname, condeferrable::int AS deferrable, condeferred::int AS deferred, pg_get_constraintdef(oid) AS definition
FROM pg_constraint
WHERE conrelid = ".driver()->tableOid($S)."
AND contype = 'f'::char
ORDER BY conkey, conname")as$J){$J['deferrable']=($J['deferrable']?'':'NOT ').'DEFERRABLE'.($J['deferred']?' INITIALLY DEFERRED':'');if(preg_match('~FOREIGN KEY\s*\((.+)\)\s*REFERENCES (.+)\((.+)\)(.*)$~iA',$J['definition'],$A)){$J['source']=array_map('Adminer\idf_unescape',array_map('trim',explode(',',$A[1])));if(preg_match('~^(("([^"]|"")+"|[^"]+)\.)?"?("([^"]|"")+"|[^"]+)$~',$A[2],$Zg)){$J['ns']=idf_unescape($Zg[2]);$J['table']=idf_unescape($Zg[4]);}$J['target']=array_map('Adminer\idf_unescape',array_map('trim',explode(',',$A[3])));$J['on_delete']=(preg_match("~ON DELETE (".driver()->onActions.")~",$A[4],$Zg)?$Zg[1]:'NO ACTION');$J['on_update']=(preg_match("~ON UPDATE (".driver()->onActions.")~",$A[4],$Zg)?$Zg[1]:'NO ACTION');$I[$J['conname']]=$J;}}return$I;}function
view($B){return["select"=>trim(get_val("SELECT pg_get_viewdef(".driver()->tableOid($B).")"))];}function
collations(){return(isset($_GET["database"])&&DB==""&&connection()->flavor!='cockroach'&&min_version(13)?get_vals("SELECT DISTINCT collcollate FROM pg_collation WHERE collprovider = 'c' ORDER BY 1"):[]);}function
information_schema($k,$L=""){$Im=["information_schema","pg_catalog","pg_toast"];if(connection()->flavor=='cockroach'){$Im[]="crdb_internal";$Im[]="pg_extension";}return
in_array($L!=""?$L:get_schema(),$Im);}function
error(){$I=h(connection()->error);if(preg_match('~^(.*\n)?([^\n]*)\n( *)\^(\n.*)?$~s',$I,$A))$I=$A[1].preg_replace('~((?:[^&]|&[^;]*;){'.strlen($A[3]).'})(.*)~','\1<b>\2</b>',$A[2]).$A[4];return
nl_br($I);}function
create_database($k,$Gb){return
queries("CREATE DATABASE ".idf_escape($k).($Gb?" TEMPLATE template0 LOCALE ".q($Gb):""));}function
drop_databases(array$j){connection()->close();return
apply_queries("DROP DATABASE",$j,'Adminer\idf_escape');}function
rename_database($B,$Gb){connection()->close();return!!queries("ALTER DATABASE ".idf_escape(DB)." RENAME TO ".idf_escape($B));}function
auto_increment(){return"";}function
alter_table($S,$B,array$o,array$te,$f,$wd,$Gb,$La,$_j){$b=[];$rk=[];if($S!=""&&$S!=$B)$rk[]="ALTER TABLE ".table($S)." RENAME TO ".table($B);$El="";$cj=($S!=""?fields($S):[]);foreach($o
as$n){$d=idf_escape($n[0]);$X=$n[1];if(!$X)$b[]="DROP $d";else{$bj=$cj[$n[0]];$Zi=($bj?process_field($bj,$bj):[]);$vo=$X[5];unset($X[5]);if($n[0]==""){if(isset($X[6]))$X[1]=($X[1]==" bigint"?" big":($X[1]==" smallint"?" small":" "))."serial";$b[]=($S!=""?"ADD ":"  ").implode($X);if(isset($X[6]))$b[]=($S!=""?"ADD":" ")." PRIMARY KEY ($X[0])";}else{if($d!=$X[0])$rk[]="ALTER TABLE ".table($B)." RENAME $d TO $X[0]";if($X[1]!=$Zi[1])$b[]="ALTER $d TYPE$X[1]";if($X[3]!=$Zi[3]||isset($X[6])!=isset($Zi[6])){$Fl=$S."_".idf_unescape($X[0])."_seq";$b[]="ALTER $d ".($X[3]?"SET".preg_replace('~GENERATED ALWAYS(.*) (STORED|VIRTUAL)~','EXPRESSION\1',$X[3]):(isset($X[6])?"SET DEFAULT nextval(".q($Fl).")":"DROP DEFAULT"));if(isset($X[6]))$El="CREATE SEQUENCE IF NOT EXISTS ".idf_escape($Fl)." OWNED BY ".idf_escape($S).".$X[0]";}if($X[2]!=$Zi[2])$b[]="ALTER $d ".($X[2]==" NULL"?"DROP NOT":"SET").$X[2];}if($vo!=$Zi[5])$rk[]="COMMENT ON COLUMN ".table($B).".$X[0] IS ".($vo!=""?substr($vo,9):"''");}}if($S==""){$b=array_merge($b,$te);$Q="";if($_j){$Cb=(connection()->flavor=='cockroach');$Q=" PARTITION BY $_j[partition_by]($_j[partition])";if($_j["partition_by"]=='HASH'){$Aj=+$_j["partitions"];for($s=0;$s<$Aj;$s++)$rk[]="CREATE TABLE ".idf_escape($B."_$s")." PARTITION OF ".idf_escape($B)." FOR VALUES WITH (MODULUS $Aj, REMAINDER $s)";}else{$bk="MINVALUE";foreach($_j["partition_names"]as$s=>$X){$Y=$_j["partition_values"][$s];$vj=" VALUES ".($_j["partition_by"]=='LIST'?"IN ($Y)":"FROM ($bk) TO ($Y)");if($Cb)$Q
.=($s?",":" (")."\n  PARTITION ".(preg_match('~^DEFAULT$~i',$X)?$X:idf_escape($X))."$vj";else$rk[]="CREATE TABLE ".idf_escape($B."_$X")." PARTITION OF ".idf_escape($B)." FOR$vj";$bk=$Y;}$Q
.=($Cb?"\n)":"");}}array_unshift($rk,"CREATE TABLE ".table($B)." (\n".implode(",\n",$b)."\n)$Q");}else{if($b)array_unshift($rk,"ALTER TABLE ".table($S)."\n".implode(",\n",$b));if($te)$rk[]="ALTER TABLE ".table($B)."\n".implode(",\n",$te);}if($El)array_unshift($rk,$El);if($f!==null)$rk[]="COMMENT ON TABLE ".table($B)." IS ".q($f);foreach($rk
as$G){if(!queries($G))return
false;}if($La!=""){foreach(fields($B)as$be=>$n){if($n["auto_increment"])return!!queries("SELECT setval(pg_get_serial_sequence(".q(table($B)).", ".q($be)."), $La)");}}return
true;}function
alter_indexes($S,$b){$i=[];$dd=[];$rk=[];$Qb=(support("concurrent_indexes")&&$_POST["concurrently"]?" CONCURRENTLY":"");foreach($b
as$X){if($X[0]=="UNIQUE"&&$X[2]=="DROP"&&!get_val("SELECT 1 FROM pg_constraint JOIN pg_class ON conindid = pg_class.oid WHERE conrelid = ".driver()->tableOid($S)." AND relname = ".q($X[1])))$X[0]="INDEX";if($X[0]!="INDEX")$i[]=($X[2]=="DROP"?"\nDROP CONSTRAINT ".idf_escape($X[1]):"\nADD".($X[1]!=""?" CONSTRAINT ".idf_escape($X[1]):"")." $X[0] ".($X[0]=="PRIMARY"?"KEY ":"")."(".implode(", ",$X[2]).")");elseif($X[2]=="DROP")$dd[]=idf_escape($X[1]);else$rk[]="CREATE INDEX$Qb ".idf_escape($X[1]!=""?$X[1]:uniqid($S."_"))." ON ".table($S).($X[3]?" USING $X[3]":"")." (".implode(", ",$X[2]).")".($X[4]?" WHERE $X[4]":"");}if($i)array_unshift($rk,"ALTER TABLE ".table($S).implode(",",$i));if($dd){$rk=array_merge(($Qb?array_map(function($u){return"DROP INDEX CONCURRENTLY $u";},$dd):["DROP INDEX ".implode(", ",$dd)]),$rk);}foreach($rk
as$G){if(!queries($G))return
false;}return
true;}function
truncate_tables(array$U){return!!queries("TRUNCATE ".implode(", ",array_map('Adminer\table',$U)));}function
drop_kinds(array$U){$I=["MATERIALIZED VIEW"=>[],"VIEW"=>[],"TABLE"=>[]];foreach($U
as$B=>$T)$I[strtoupper($T["Engine"])][]=table($B);return
array_filter($I);}function
drop_views(array$Co){return
drop_tables($Co);}function
drop_tables(array$U){$xm=[];foreach($U
as$S)$xm[$S]=table_status1($S);foreach(drop_kinds($xm)as$tg=>$Uh){if(!queries("DROP $tg ".implode(", ",$Uh)))return
false;}return
true;}function
move_tables(array$U,array$Co,$cn){foreach(array_merge($U,$Co)as$S){$Q=table_status1($S);if(!queries("ALTER ".strtoupper($Q["Engine"])." ".table($S)." SET SCHEMA ".idf_escape($cn)))return
false;}return
true;}function
trigger($B,$S){if($B=="")return["Statement"=>"EXECUTE PROCEDURE ()"];$e=[];$Z="WHERE trigger_schema = current_schema() AND event_object_table = ".q($S)." AND trigger_name = ".q($B);foreach(get_rows("SELECT * FROM information_schema.triggered_update_columns $Z")as$J)$e[]=$J["event_object_column"];$I=[];foreach(get_rows('SELECT trigger_name AS "Trigger", action_timing AS "Timing", event_manipulation AS "Event", \'FOR EACH \' || action_orientation AS "Type", action_statement AS "Statement"
FROM information_schema.triggers'."
$Z
ORDER BY event_manipulation DESC")as$J){if($e&&$J["Event"]=="UPDATE")$J["Event"].=" OF";$J["Of"]=implode(", ",$e);if($I)$J["Event"].=" OR $I[Event]";$I=$J;}return$I;}function
triggers($S){$I=[];$He=[];foreach(get_rows('SELECT t.tgname, r.routine_schema AS ns, r.specific_name AS function, r.routine_name AS name
FROM pg_catalog.pg_trigger t
JOIN information_schema.routines r ON substring(r.specific_name, \'[0-9]+$\')::oid = t.tgfoid
WHERE NOT t.tgisinternal AND t.tgrelid = (
	SELECT c.oid FROM pg_catalog.pg_class c JOIN pg_catalog.pg_namespace n ON n.oid = c.relnamespace WHERE n.nspname = current_schema() AND c.relname = '.q($S).'
)')as$J)$He[array_shift($J)]=$J;foreach(get_rows("SELECT * FROM information_schema.triggers WHERE trigger_schema = current_schema() AND event_object_table = ".q($S))as$J){$Fn=trigger($J["trigger_name"],$S);$I[$Fn["Trigger"]]=[$Fn["Timing"],$Fn["Event"]];if($He[$Fn["Trigger"]])$I[$Fn["Trigger"]][]=$He[$Fn["Trigger"]];}return$I;}function
trigger_options(){return["Timing"=>["BEFORE","AFTER"],"Event"=>["INSERT","UPDATE","UPDATE OF","DELETE","INSERT OR UPDATE","INSERT OR UPDATE OF","DELETE OR INSERT","DELETE OR UPDATE","DELETE OR UPDATE OF","DELETE OR INSERT OR UPDATE","DELETE OR INSERT OR UPDATE OF",],"Type"=>["FOR EACH ROW","FOR EACH STATEMENT"],];}function
routine($B,$V){$Ri=routine_options($V);$Al=array_intersect_key(["VOLATILITY"=>"CASE p.provolatile WHEN 'i' THEN 'IMMUTABLE' WHEN 's' THEN 'STABLE' ELSE 'VOLATILE' END","NULL_INPUT"=>"CASE WHEN p.proisstrict THEN 'RETURNS NULL ON NULL INPUT' ELSE 'CALLED ON NULL INPUT' END","SECURITY"=>"CASE WHEN p.prosecdef THEN 'SECURITY DEFINER' ELSE 'SECURITY INVOKER' END","PARALLEL"=>"CASE p.proparallel WHEN 's' THEN 'PARALLEL SAFE' WHEN 'r' THEN 'PARALLEL RESTRICTED' ELSE 'PARALLEL UNSAFE' END",],$Ri);foreach($Al
as$x=>$M)$Al[$x]="$M AS \"$x\"";$K=get_rows('SELECT r.routine_definition AS definition, LOWER(r.external_language) AS language, '.($Al?implode(', ',$Al).', ':'').'r.*
FROM information_schema.routines r
LEFT JOIN pg_catalog.pg_proc p ON p.oid::text = substring(r.specific_name, \'[0-9]+$\')
WHERE r.routine_schema = current_schema() AND r.specific_name = '.q($B));if(!$K)return[];$I=$K[0];$I["definition"]=trim("$I[definition]","\r\n");$I["options"]=array_intersect_key($I,$Ri);$I["returns"]=["type"=>preg_replace('~^_(.*)~','\1[]',"$I[type_udt_name]")];$I["fields"]=get_rows("SELECT COALESCE(parameter_name, ordinal_position::text) AS field,
	CASE data_type WHEN 'USER-DEFINED' THEN udt_name WHEN 'ARRAY' THEN substr(udt_name, 2) || '[]' ELSE data_type END AS type,
	character_maximum_length AS length, parameter_mode AS inout, parameter_default AS \"default\", TRUE AS \"null\"
FROM information_schema.parameters
WHERE specific_schema = current_schema() AND specific_name = ".q($B)."
ORDER BY ordinal_position");return$I;}function
routines(){return
get_rows('SELECT specific_name AS "SPECIFIC_NAME", routine_type AS "ROUTINE_TYPE", routine_name AS "ROUTINE_NAME", type_udt_name AS "DTD_IDENTIFIER"
FROM information_schema.routines
WHERE routine_schema = current_schema()'.(connection()->flavor=='cockroach'?'':"
AND substring(specific_name, '[0-9]+\$')::oid NOT IN (SELECT objid FROM pg_catalog.pg_depend WHERE classid = 'pg_proc'::regclass AND deptype = 'e')").'
ORDER BY SPECIFIC_NAME');}function
routine_languages(){$I=[];foreach(get_vals("SELECT LOWER(lanname) FROM pg_catalog.pg_language")as$Bg)$I[$Bg]=(preg_match('~sql$~',$Bg)?"pgsql":"txt");return$I;}function
routine_options($bl){$Cb=(connection()->flavor=='cockroach');$wl=($Cb?[]:["SECURITY"=>["SECURITY INVOKER","SECURITY DEFINER"]]);if($bl=="PROCEDURE")return$wl;return["VOLATILITY"=>["VOLATILE","STABLE","IMMUTABLE"],"NULL_INPUT"=>["CALLED ON NULL INPUT","RETURNS NULL ON NULL INPUT"],]+$wl+($Cb?[]:["PARALLEL"=>["PARALLEL UNSAFE","PARALLEL RESTRICTED","PARALLEL SAFE"],]);}function
routine_id($B,array$J){$I=[];foreach($J["fields"]as$n){$y=$n["length"];$I[]=$n["type"].($y?"($y)":"");}return
idf_escape($B)."(".implode(", ",$I).")";}function
last_id($H){$J=(is_object($H)?$H->fetch_row():[]);return($J?$J[0]:0);}function
explain(Db$g,$G){return$g->query("EXPLAIN $G");}function
found_rows(array$T,array$Z){if(preg_match("~ rows=([0-9]+)~",get_val("EXPLAIN SELECT * FROM ".idf_escape($T["Name"]).($Z?" WHERE ".implode(" AND ",$Z):"")),$Lk))return$Lk[1];}function
types($Td=false){$Cb=connection()->flavor=='cockroach';$ug=($Cb?"'e'":"'b','c','d','e'".(min_version(9.2)?",'r'":""));return
get_key_vals("SELECT t.oid, t.typname
FROM pg_type t
WHERE t.typnamespace = ".driver()->nsOid."
AND t.typtype IN ($ug)".($Cb?"
AND t.typelem = 0":"
AND (t.typrelid = 0 OR (SELECT c.relkind FROM pg_class c WHERE c.oid = t.typrelid) = 'c')"."
AND NOT EXISTS (SELECT 1 FROM pg_type e WHERE e.typarray = t.oid)".($Td?'':"
AND t.oid NOT IN (SELECT objid FROM pg_catalog.pg_depend WHERE classid = 'pg_type'::regclass AND deptype = 'e')"))."
ORDER BY t.typname");}function
type_values($t){$_d=get_vals("SELECT enumlabel FROM pg_enum WHERE enumtypid = $t ORDER BY enumsortorder");return($_d?"'".implode("', '",array_map('addslashes',$_d))."'":"");}function
collation_name($yi){return(min_version(9.1)?"(SELECT collname FROM pg_collation WHERE oid = $yi AND collname != 'default')":"NULL");}function
type_definition($t){$V=first(get_rows("SELECT typtype, typisdefined::int AS defined, typrelid FROM pg_type WHERE oid = $t"));$I=["kind"=>($V?$V["typtype"]:""),"definition"=>""];if(!$V||!$V["defined"])return$I;switch($I["kind"]){case'e':$yo=get_vals("SELECT enumlabel FROM pg_enum WHERE enumtypid = $t ORDER BY enumsortorder");$I["definition"]="AS ENUM (".implode(", ",array_map('Adminer\q',$yo)).")";break;case'c':$e=[];foreach(get_rows("SELECT attname, format_type(atttypid, atttypmod) AS full_type, ".collation_name("attcollation")." AS collation
FROM pg_attribute
WHERE attrelid = $V[typrelid] AND attnum > 0 AND NOT attisdropped
ORDER BY attnum")as$J)$e[]=idf_escape($J["attname"])." $J[full_type]".($J["collation"]?" COLLATE ".idf_escape($J["collation"]):"");$I["definition"]="AS (\n\t".implode(",\n\t",$e)."\n)";break;case'd':$ad=first(get_rows("SELECT format_type(typbasetype, typtypmod) AS base, typnotnull::int AS notnull, typdefault, ".collation_name("typcollation")." AS collation
FROM pg_type WHERE oid = $t"));$I["definition"]="AS $ad[base]".($ad["collation"]?" COLLATE ".idf_escape($ad["collation"]):"").($ad["typdefault"]!=""?" DEFAULT $ad[typdefault]":"").($ad["notnull"]?" NOT NULL":"");foreach(get_rows("SELECT conname, pg_get_constraintdef(oid) AS definition FROM pg_constraint WHERE contypid = $t AND contype != 'n' ORDER BY conname")as$J)$I["definition"].=" CONSTRAINT ".idf_escape($J["conname"])." $J[definition]";break;case'r':$Ak=first(get_rows("SELECT format_type(rngsubtype, NULL) AS subtype,
(SELECT opcname FROM pg_opclass WHERE oid = rngsubopc) AS subtype_opclass,
".collation_name("rngcollation")." AS collation,
NULLIF(rngcanonical, 0)::regproc::text AS canonical,
NULLIF(rngsubdiff, 0)::regproc::text AS subtype_diff".(min_version(14)?",
(SELECT typname FROM pg_type WHERE oid = rngmultitypid) AS multirange_type_name":"")."
FROM pg_range WHERE rngtypid = $t"));$Ri=[];foreach(["subtype"=>0,"subtype_opclass"=>1,"collation"=>1,"canonical"=>0,"subtype_diff"=>0,"multirange_type_name"=>1]as$x=>$Fd){if($Ak[$x]!="")$Ri[]=strtoupper($x)." = ".($Fd?idf_escape($Ak[$x]):$Ak[$x]);}$I["definition"]="AS RANGE (".implode(", ",$Ri).")";}return$I;}function
schemas(){return
get_vals("SELECT nspname FROM pg_namespace ORDER BY nspname");}function
get_schema(){if($_GET["ns"]!="")return$_GET["ns"];return(string)get_val("SELECT current_schema()");}function
set_schema($L,$h=null){$_GET["ns"]=$L;$I=get_val("SELECT set_config('search_path', ".q(idf_escape($L)).", false) FROM pg_namespace WHERE nspname = ".q($L),0,$h);driver()->setUserTypes(types(true));return!!$I;}function
schema_comment($L){return(string)get_val("SELECT obj_description(oid, 'pg_namespace') FROM pg_namespace WHERE nspname = ".q($L));}function
set_schema_comment($L,$f){return!!queries("COMMENT ON SCHEMA ".idf_escape($L)." IS ".q($f));}function
drop_sql(array$U){$I="";foreach(drop_kinds($U)as$tg=>$Uh)$I
.="DROP $tg IF EXISTS ".implode(", ",$Uh).";\n";return($I?"$I\n":"");}function
foreign_keys_sql($S){$I="";$oe=foreign_keys($S);ksort($oe);$Bb=(min_version(11)?array_flip(get_vals("SELECT conname FROM pg_constraint WHERE conrelid = ".driver()->tableOid($S)." AND contype = 'f' AND conparentid != 0")):[]);$Ii=(driver()->partitionsInfo($S)?"":"ONLY ");foreach(array_diff_key($oe,$Bb)as$ne=>$me){$I
.="ALTER TABLE $Ii".table($S)." ADD CONSTRAINT ".idf_escape($ne)." ".preg_replace_callback('~( REFERENCES )([^(.]+)\(~',function(array$A){return$A[1].table(idf_unescape($A[2]))."(";},$me["definition"]).";\n";}return($I?"$I\n":$I);}function
indexes_sql($S,$ek=""){$I="";$G="SELECT indexdef, quote_ident(schemaname) || '.' || quote_ident(tablename) AS qualified, quote_ident(current_database()) AS db
FROM pg_catalog.pg_indexes
WHERE schemaname = current_schema() AND tablename = ".q($S).($ek!=""?" AND indexname != ".q($ek):"").(min_version(11)?"
AND NOT EXISTS (SELECT 1 FROM pg_inherits WHERE inhrelid = (quote_ident(schemaname) || '.' || quote_ident(indexname))::regclass)":"");foreach(get_rows($G,null,"-- ")as$J)$I
.="\n\n".str_replace([" $J[db].$J[qualified] USING "," $J[qualified] USING "]," ".table($S)." USING ",$J["indexdef"]).";";return$I;}function
create_sql($S,$La,$Am){$Wk=[];$Hl=[];$Il=[];$Gl=[];$Q=table_status1($S);if(is_view($Q)){$Bo=view($S);$i="CREATE ".strtoupper($Q["Engine"])." ".table($S)." AS ".rtrim($Bo["select"],";").";";return
rtrim($i.indexes_sql($S),';');}$o=fields($S);if(count($Q)<2||empty($o))return"";$Ob=($Q['Comment']?"\n\nCOMMENT ON TABLE ".table($Q['Name'])." IS ".q($Q['Comment']).";":"");foreach($o
as$be=>$n){if($n['comment'])$Ob
.="\n\nCOMMENT ON COLUMN ".table($Q['Name']).".".idf_escape($be)." IS ".q($n['comment']).";";}$vj=driver()->partitionsInfo($Q['Name']);$xj=($vj?"\nPARTITION BY $vj[partition_by]($vj[partition])":"");if($Q['partition_of']!=""){$Rm=driver()->tableOid($S);$vb=get_vals("SELECT 'CONSTRAINT ' || quote_ident(conname) || ' ' || pg_get_constraintdef(oid)
FROM pg_constraint
WHERE conrelid = $Rm AND contype = 'c' AND conislocal
ORDER BY conname");$I="CREATE TABLE ".table($Q['Name'])." PARTITION OF ".table($Q['partition_of']).($vb?" (\n    ".implode(",\n    ",$vb)."\n)":"")." ".get_val("SELECT pg_get_expr(relpartbound, oid) FROM pg_class WHERE oid = $Rm")."$xj;$Ob".indexes_sql($S);return
rtrim($I,';');}$I="CREATE TABLE ".table($Q['Name'])." (\n    ";$Pm=q(table($Q['Name']));foreach($o
as$n){$Jl="";if($n['default']=="nextval('$Q[Name]_$n[field]_seq')"){$Jl=table("$Q[Name]_$n[field]_seq");$n['default']=null;$n['full_type']=preg_replace('~int(eger)?~','serial',$n['full_type']);}$tj=idf_escape($n['field']).' '.full_type_sql($n).preg_replace_callback('~(nextval\(\')([^.\']+)\'~',function(array$A){return$A[1].str_replace("'","''",table(idf_unescape($A[2])))."'";},default_value($n)).($n['null']?"":" NOT NULL");$Wk[]=$tj;if(preg_match('~nextval\(\'([^\']+)\'\)~',$n['default'],$ah)){$Fl=$ah[1];$im=first(get_rows((min_version(10)?"SELECT *, cache_size AS cache_value FROM pg_sequences WHERE schemaname = current_schema() AND sequencename = ".q(idf_unescape($Fl)):"SELECT * FROM $Fl"),null,"-- "));$El=table(idf_unescape($Fl));$Hl[]=($Am=="DROP+CREATE"?"DROP SEQUENCE IF EXISTS $El;\n":"")."CREATE SEQUENCE $El INCREMENT $im[increment_by] MINVALUE $im[min_value] MAXVALUE $im[max_value]"." CACHE $im[cache_value];";if(get_val("SELECT pg_get_serial_sequence($Pm, ".q($n['field']).")"))$Il[]="\n\nALTER SEQUENCE $El OWNED BY ".table($Q['Name']).".".idf_escape($n['field']).";";if($La)$Gl[]=$El;}elseif($La&&$n['auto_increment']){$El=($Jl?"":get_val("SELECT pg_get_serial_sequence($Pm, ".q($n['field']).")::regclass"));$Gl[]=($El?table(idf_unescape($El)):$Jl);}}if(!empty($Hl))$I=implode("\n\n",$Hl)."\n\n$I";$ek="";foreach(indexes($S)as$If=>$v){if($v['type']=='PRIMARY'){$ek=$If;$Wk[]="CONSTRAINT ".idf_escape($If)." PRIMARY KEY (".implode(', ',array_map('Adminer\idf_escape',$v['columns'])).")";}}foreach(driver()->checkConstraints($S)as$Ub=>$Wb)$Wk[]="CONSTRAINT ".idf_escape($Ub)." CHECK ($Wb)";$I
.=implode(",\n    ",$Wk)."\n)";$I
.=$xj;$I
.=(min_version(12)?"":"\nWITH (oids = ".($Q['Oid']?'true':'false').")").";";$I
.=implode($Il);$I
.=$Ob;$I
.=indexes_sql($S,$ek);foreach(array_filter($Gl)as$El){$im=first(get_rows("SELECT last_value, is_called::int FROM $El",null,"-- "));if($im['is_called'])$I
.="\n\nDO \$\$ BEGIN PERFORM setval(".q($El).", $im[last_value]); END \$\$;";}return
rtrim($I,';');}function
truncate_sql($S){return"TRUNCATE ".table($S);}function
truncate_all_sql(array$U){return($U?"TRUNCATE ".implode(", ",array_map('Adminer\table',$U)).";\n\n":"");}function
trigger_sql($S){$Q=table_status1($S);$I="";$Bb=(min_version(13)?array_flip(get_vals("SELECT tgname FROM pg_trigger WHERE tgrelid = ".driver()->tableOid($S)." AND tgparentid != 0")):[]);foreach(array_diff_key(triggers($S),$Bb)as$En=>$Dn){$Fn=trigger($En,$Q['Name']);$I
.="\nCREATE TRIGGER ".idf_escape($Fn['Trigger'])." $Fn[Timing] $Fn[Event] ON ".table($Q['Name'])." $Fn[Type] $Fn[Statement];;\n";}return$I;}function
use_sql($vc,$Am=""){$B=idf_escape($vc);$I="";if(preg_match('~CREATE~',$Am)){if($Am=="DROP+CREATE")$I="DROP DATABASE IF EXISTS $B;\n";$I
.="CREATE DATABASE $B;\n";}return"$I\\connect $B";}function
use_schema_sql($L,$Am){$B=idf_escape($L);$I="";if(preg_match('~CREATE~',$Am)){if($Am=="DROP+CREATE")$I="DROP SCHEMA IF EXISTS $B CASCADE;\n";$I
.="CREATE SCHEMA IF NOT EXISTS $B;\n";$f=schema_comment($L);if($f!="")$I
.="COMMENT ON SCHEMA $B IS ".q($f).";\n";}return$I."SET search_path TO $B";}function
show_variables(){return
get_rows("SHOW ALL");}function
process_list(){return
get_rows("SELECT * FROM pg_stat_activity ORDER BY ".(min_version(9.2)?"pid":"procpid"));}function
convert_field(array$n){if(preg_match('~^(geometry|geography)$~',$n["type"])&&strpos($n["full_type"],"[")===false)return"ST_AsEWKT(".idf_escape($n["field"]).")";}function
unconvert_field(array$n,$I){return($n["composite"]?"$I::".full_type_sql($n):$I);}function
support($Yd){return
preg_match('~^(check|columns|comment|database|drop_col|dump|descidx|fast_status|indexes|kill|partial_indexes|routine'.'|routine_default|scheme|sequence|sql|table|trigger|type|variables|view'.(min_version(9.3)?'|materializedview':'').(min_version(11)?'|procedure':'').(connection()->flavor=='cockroach'?'':'|deferrable').(connection()->flavor=='cockroach'?'':'|transaction_ddl').(connection()->flavor=='cockroach'||!min_version(9.1)?'':'|extension').(connection()->flavor=='cockroach'||!min_version(9.2)?'':'|concurrent_indexes').(connection()->flavor=='cockroach'?'':'|processlist').')$~',$Yd);}function
kill_process($t){return
queries("SELECT pg_terminate_backend(".number($t).")");}function
max_connections(){return
get_val("SHOW max_connections");}}add_driver("sqlite","SQLite");if(isset($_GET["sqlite"])){define('Adminer\DRIVER',"sqlite");if(class_exists("SQLite3")&&$_GET["ext"]!="pdo"){abstract
class
SqliteDb
extends
SqlDb{var$extension="SQLite3";private$link;function
attach(array$N,$W,#[\SensitiveParameter]
$E){$this->link=new
\SQLite3($N["path"]);if(method_exists($this->link,'setAuthorizer'))$this->link->setAuthorizer([$this,'authorize']);$Ao=\SQLite3::version();$this->server_info=$Ao["versionString"];return'';}function
query($G,$Rn=false){$H=adminer()->executeQuery($G,function()use($G){return@$this->link->query($G);});$this->error="";if(!$H){$this->errno=$this->link->lastErrorCode();$this->error=$this->link->lastErrorMsg();return
false;}elseif($H->numColumns())return
new
Result($H);$this->affected_rows=$this->link->changes();return
true;}function
quote($R){return(is_utf8($R)?"'".$this->link->escapeString($R)."'":"x'".bin2hex($R)."'");}}class
Result{var$num_rows;private$result,$offset=0;function
__construct($H){$this->result=$H;}function
fetch_assoc(){return$this->result->fetchArray(SQLITE3_ASSOC);}function
fetch_row(){return$this->result->fetchArray(SQLITE3_NUM);}function
fetch_field(){$Qn=[1=>"integer","real","text","blob","null"];$d=$this->offset++;return(object)["name"=>$this->result->columnName($d),"native_type"=>$Qn[$this->result->columnType($d)],];}}}elseif(extension_loaded("pdo_sqlite")){abstract
class
SqliteDb
extends
PdoDb{var$extension="PDO_SQLite";function
attach(array$N,$W,#[\SensitiveParameter]
$E){$I=$this->dsn(DRIVER.":".$N["path"],"","",[],(class_exists('Pdo\Sqlite')?'Pdo\Sqlite':'PDO'));if(!$I&&method_exists($this->pdo,'setAuthorizer'))$this->pdo->setAuthorizer([$this,'authorize']);return$I;}function
quote($R){return(is_utf8($R)?parent::quote($R):"x'".bin2hex($R)."'");}function
store_result($H=null){$sa=$this->affected_rows;$I=parent::store_result($H);if(!$H&&$I===true)$this->affected_rows=$sa;return$I;}}}if(class_exists('Adminer\SqliteDb')){class
Db
extends
SqliteDb{private$attaching=false;private$total_changes=0;function
attach(array$N,$W,#[\SensitiveParameter]
$E){parent::attach($N,$W,$E);$this->total_changes=0;$this->query("PRAGMA foreign_keys = 1");$this->query("PRAGMA busy_timeout = 500");return'';}function
query($G,$Rn=false){$I=parent::query($G,$Rn);if($this->affected_rows){$H=parent::query("SELECT total_changes()");$J=($H?$H->fetch_row():false);if($J){if($J[0]==$this->total_changes)$this->affected_rows=0;$this->total_changes=$J[0];}}return$I;}function
select_db($p){if(preg_match('~^file:~',$p)&&!check_sqlite_name($p))return
false;$G="ATTACH ".$this->quote(preg_match("~(^[/\\\\]|:)~",$p)?$p:dirname($_SERVER["SCRIPT_FILENAME"])."/$p")." AS a";$this->attaching=true;$Ia=is_readable(file_from_uri($p))&&$this->query($G);$this->attaching=false;if($Ia)return!self::attach(server_parts(["path"=>$p]),'','');return
false;}function
authorize($ia,$Ca){return($ia!=24||$Ca===''||$this->attaching?0:1);}}}class
Driver
extends
SqlDriver{static$extensions=["SQLite3","PDO_SQLite"];static$jush="sqlite";static$passwords=false;static$serverFile=true;protected$types=[["integer"=>0,"real"=>0,"numeric"=>0,"text"=>0,"blob"=>0]];var$insertFunctions=["date"=>"current_date","time"=>"current_timestamp",];var$editFunctions=["^(?!.*(char|clob|text|blob))."=>"+/-","char|clob|text"=>"||",];var$fulltextOperator="MATCH";var$functions=["hex","length","lower","round","unixepoch","upper"];var$grouping=["avg","count","count distinct","group_concat","max","min","sum"];function
operators($Km){$I=["=","<",">","<=",">=","!=","&","LIKE","LIKE %%","IN","BETWEEN","IS NULL","NOT LIKE","NOT IN","IS NOT NULL"];if(preg_match('~^fts\d+$~i',(string)idx($Km,"Engine")))$I[]="MATCH";$I[]="SQL";return$I;}static
function
connect($N,$W,#[\SensitiveParameter]
$E){return
parent::connect(":memory:","","");}function
__construct(Db$g){parent::__construct($g);if(min_version(3.31,0,$g))$this->generated=["STORED","VIRTUAL"];if(min_version(3.37,0,$g))$this->types[0]["any"]=0;}function
structuredTypes(){return
array_keys($this->types[0]);}function
quoteBinary($kl){return"x".q(bin2hex($kl));}function
typeName(\stdClass$n){$I=strtolower(idx((array)$n,'sqlite:decl_type',parent::typeName($n)));return
idx(["string"=>"text","double"=>"real"],$I,$I);}function
engines(){$I=["table"];if(min_version("3.8.2")){if(min_version(3.37)){$I[]="STRICT";$I[]="STRICT, WITHOUT ROWID";}$I[]="WITHOUT ROWID";}return$I;}private
function
isVirtual(array$T){$wd=$T["Engine"];return$wd!=""&&!in_array($wd,array_merge(["view"],$this->engines()));}function
quoteStart(){return"[`[]|".parent::quoteStart();}function
quoteEnd($P){return($P=='['?']':parent::quoteEnd($P));}function
supportsIndex(array$T){return!is_view($T)&&!$this->isVirtual($T);}function
supportsAlterIndex(array$T){return$this->supportsIndex($T);}function
supportsAlterTable(array$Km){return!$this->isVirtual($Km);}function
shadowTables($S){$I=[];if(min_version(3.37)){foreach(get_vals("SELECT name FROM pragma_table_list WHERE schema = 'main' AND type = 'shadow' ORDER BY name")as$B){if(preg_match('(^'.preg_quote($S).'_[^_]*$)',$B))$I[]=["table"=>$B,"ns"=>""];}}return$I;}function
fulltextSql($B,array$v,$G,$ab){return
idf_escape($B)." MATCH ".q($G);}function
insertUpdate($S,array$K,array$ek){$yo=[];foreach($K
as$O)$yo[]="(".implode(", ",$O).")";return
queries("REPLACE INTO ".table($S)." (".implode(", ",array_keys(reset($K))).") VALUES\n".implode(",\n",$yo));}function
tableHelp($B,$ig=false){if(preg_match('~^sqlite_(seq|stat.)~',$B,$A))return"fileformat2.html#$A[1]tab";if(preg_match('~^sqlite(_temp)?_(master|schema)$~',$B))return"schematab.html";}function
checkConstraints($S){$i=get_val("SELECT sql FROM sqlite_master WHERE type = 'table' AND name = ".q($S),0,$this->conn);preg_match_all('~\s(?:CONSTRAINT\s+("(?:[^"]|"")*"|`(?:[^`]|``)*`|\[[^]]*]|\S+)\s+)?CHECK\s*(\(((?>[^()]+)|(?2))*\))~',$i,$ah,PREG_SET_ORDER);$I=[];foreach($ah
as$A){$Ab=trim(substr($A[2],1,-1));$I[$A[1]!=""?idf_unescape($A[1]):$Ab]=$Ab;}return$I;}function
allFields(){$I=[];if(min_version(3.16)){$K=get_rows('SELECT m.name AS tab, p.name AS field, p.type, p."notnull", p.pk AS '.idf_escape("primary")."
FROM sqlite_master m, pragma_table_".(min_version(3.31)?"x":"")."info(m.name) p
WHERE m.type IN ('table', 'view')".(min_version(3.31)?"
AND p.hidden != 1":"").(min_version(3.37)?"
AND m.name NOT IN (SELECT name FROM pragma_table_list WHERE type = 'shadow')":"")."
ORDER BY (m.name LIKE 'sqlite_%'), m.name, p.cid",$this->conn);foreach($K
as$J){$J["type"]=type_affinity($J["type"]);$J["null"]=!$J["notnull"];$I[$J["tab"]][]=$J;}}else$I=parent::allFields();return$I;}}function
idf_escape($u){return'"'.str_replace('"','""',$u).'"';}function
table($u){return
idf_escape($u);}function
get_databases($re){return[];}function
limit($G,$Z,$z,$xi=0,$Dl=" "){return" $G$Z".($z?$Dl."LIMIT $z".($xi?" OFFSET $xi":""):"");}function
limit1($S,$G,$Z,$Dl="\n"){return(preg_match('~^INTO~',$G)||get_val("SELECT sqlite_compileoption_used('ENABLE_UPDATE_DELETE_LIMIT')")?limit($G,$Z,1,0,$Dl):" $G WHERE rowid = (SELECT rowid FROM ".table($S).$Z.$Dl."LIMIT 1)");}function
db_collation($k,array$Hb){return
get_val("PRAGMA encoding");}function
logged_user(){return
get_current_user();}function
virtual_module($jm){return(preg_match('~^CREATE\s+VIRTUAL\s+TABLE\s+(?:IF\s+NOT\s+EXISTS\s+)?(?:"[^"]*+"|`[^`]*+`|\[[^\]]*+\]|[^\s(]+)\s+USING\s+([a-z0-9_]+)~i',$jm,$A)?$A[1]:"");}function
parse_comments($jm){$I=[];if(virtual_module($jm)!="")return$I;preg_match_all('~\'(?:[^\']|\'\')*\'|"(?:[^"]|"")*"|`(?:[^`]|``)*`|\[[^]]*]|--[^\n]*|/\*.*?\*/|[(),\n]|[^-/\'"`[(),\n]+|[-/]~s',$jm,$ah);$Ic=0;$Uh=[];$Cg="";$hi=true;foreach($ah[0]as$vn){if(preg_match('~^--~',$vn)){if($Ic==1&&!$hi){$B=($Cg=="("?"":($Cg==","?idx($Uh,count($Uh)-2):end($Uh)));if(is_string($B))$I[$B]=trim(substr($vn,2));}}elseif($vn=="\n")$hi=true;elseif(trim($vn)!=""&&!preg_match('~^/\*~',$vn)){$hi=false;$Cg=($Ic==1&&$vn==","?",":($Ic==0&&$vn=="("?"(":""));if($Cg)$Uh[]=false;elseif($Ic==1&&end($Uh)===false&&$vn!="("&&$vn!=")"){$zk=preg_match('~^[\'"`[]~',$vn);$Oo=($zk?idf_unescape($vn):preg_replace('~\s.*~s','',trim($vn)));$Uh[count($Uh)-1]=($zk||!preg_match('~^(CONSTRAINT|PRIMARY|UNIQUE|CHECK|FOREIGN)$~i',$Oo)?$Oo:null);}$Ic+=($vn=="("?1:($vn==")"?-1:0));}}return$I;}function
tables_list(){return
get_key_vals("SELECT name, type FROM sqlite_master WHERE type IN ('table', 'view')".(min_version(3.37)?" AND name NOT IN (SELECT name FROM pragma_table_list WHERE type = 'shadow')":"")."
ORDER BY (name LIKE 'sqlite_%'), name");}function
count_tables(array$j){return[];}function
db_status(){$nj=get_val("PRAGMA page_size");$Ae=get_val("PRAGMA freelist_count")*$nj;return["Data_length"=>get_val("PRAGMA page_count")*$nj-$Ae,"Index_length"=>0,"Data_free"=>$Ae,];}function
table_status($B="",$Xd=false){$I=[];$K=[];if(!$Xd&&$B==""){connection()->query("PRAGMA optimize = 0x10002");$K=get_key_vals("SELECT tbl, MAX(CAST(stat AS integer)) FROM sqlite_stat1 GROUP BY tbl");}foreach(get_rows("SELECT name AS Name, type AS Engine, sql, 'rowid' AS Oid, '' AS Auto_increment".(min_version(3.37)?", name IN (SELECT name FROM pragma_table_list WHERE type = 'shadow') AS dependent":"")." FROM sqlite_master WHERE type IN ('table', 'view') ".($B!=""?"AND name = ".q($B):"ORDER BY (name LIKE 'sqlite_%'), name"))as$J){if($J["Engine"]=="table"){$jm=preg_replace('~(?:\s|--[^\n]*|/\*.*?\*/)+$~s','',$J["sql"]);$Cm=preg_replace('~.*\)~s','',$jm);$J["Engine"]=virtual_module($J["sql"])?:(implode(", ",array_filter([(preg_match('~\bSTRICT\b~i',$Cm)?"STRICT":0),(preg_match('~\bWITHOUT\s+ROWID\b~i',$Cm)?"WITHOUT ROWID":0),]))?:"table");$J["Comment"]=idx(parse_comments($J["sql"]),"","");}unset($J["sql"]);$J["Rows"]=idx($K,$J["Name"],0);$I[$J["Name"]]=$J;}if(!$Xd){foreach(get_rows("SELECT * FROM sqlite_sequence".($B!=""?" WHERE name = ".q($B):""),null,"")as$J)$I[$J["name"]]["Auto_increment"]=$J["seq"];}return$I;}function
is_view(array$T){return$T["Engine"]=="view";}function
fk_support(array$T){return!get_val("SELECT sqlite_compileoption_used('OMIT_FOREIGN_KEY')");}function
type_affinity($V){$V=strtolower($V);return(preg_match('~int~i',$V)?"integer":(preg_match('~char|clob|text~i',$V)?"text":(preg_match('~blob~i',$V)?"blob":(preg_match('~real|floa|doub~i',$V)?"real":(preg_match('~any~i',$V)?"any":"numeric")))));}function
fields($S){$I=[];$jm=get_val("SELECT sql FROM sqlite_master WHERE type = 'table' AND name = ".q($S));$jk=["select"=>1,"where"=>1,"order"=>1];if(!preg_match('~^sqlite(_temp)?_(master|schema)$~',$S))$jk+=["insert"=>1,"update"=>1];$Ce=preg_match('~^fts\d+$~i',virtual_module($jm));$Ob=parse_comments($jm);foreach(get_rows("PRAGMA table_".(min_version(3.31)?"x":"")."info(".table($S).")")as$J){if($J["hidden"]==1)continue;$B=$J["name"];$V=strtolower($J["type"]);$l=$J["dflt_value"];preg_match('~^(.+?)\s*(?:\((.*)\))?$~s',$V,$Cj);$zk=preg_match("~^'(?:[^']|'')*'$~",$l);$I[$B]=["field"=>$B,"type"=>($Ce?"text":($Cj?$Cj[1]:type_affinity($V))),"full_type"=>$V,"length"=>($Ce?"":idx($Cj,2,"")),"default"=>($zk?idf_unescape($l):($l=="NULL"?null:$l)),"default_sql"=>($l!==null&&!$zk&&$l!="NULL"&&!is_numeric($l)),"null"=>!$J["notnull"],"privileges"=>$jk,"primary"=>$J["pk"],"comment"=>idx($Ob,$B,""),];if($J["pk"]&&preg_match('~\bAUTOINCREMENT\b~i',$jm))$I[$B]["auto_increment"]=true;}$u='[(,]\s*(("[^"]*+")+|[a-z0-9_]+)';$Rk='(?:[^,()\']|\'[^\']*+\'|\([^)]*+\))*?';preg_match_all('~'.$u.'\s+text\b'.$Rk.'COLLATE\s+(\'[^\']+\'|[a-z0-9_]+)~i',$jm,$ah,PREG_SET_ORDER);foreach($ah
as$A){$B=idf_unescape($A[1]);if($I[$B])$I[$B]["collation"]=trim($A[3],"'");}preg_match_all('~'.$u.'\s'.$Rk.'GENERATED\s+ALWAYS\s+AS\s*\((.+?)\)\s+(STORED|VIRTUAL)~i',$jm,$ah,PREG_SET_ORDER);foreach($ah
as$A){$B=idf_unescape($A[1]);if($I[$B]){$I[$B]["default"]=$A[3];$I[$B]["generated"]=strtoupper($A[4]);}}return$I;}function
indexes($S,$h=null){$h=connection($h);$I=[];$jm=get_val("SELECT sql FROM sqlite_master WHERE type = 'table' AND name = ".q($S),0,$h);if(preg_match('~^fts\d+$~i',virtual_module($jm)))return[$S=>["type"=>"FULLTEXT","columns"=>array_keys(fields($S)),"lengths"=>[],"descs"=>[]]];if(preg_match('~\bPRIMARY\s+KEY\s*\((([^)"]+|"[^"]*"|`[^`]*`)++)~i',$jm,$A)){$I[""]=["type"=>"PRIMARY","columns"=>[],"lengths"=>[],"descs"=>[]];preg_match_all('~((("[^"]*+")+|(?:`[^`]*+`)+)|(\S+))(\s+(ASC|DESC))?(,\s*|$)~i',$A[1],$ah,PREG_SET_ORDER);foreach($ah
as$A){$I[""]["columns"][]=idf_unescape($A[2]).$A[4];$I[""]["descs"][]=(preg_match('~DESC~i',$A[5])?'1':null);}}if(!$I){foreach(get_rows("PRAGMA table_info(".table($S).")",$h)as$J){if($J["pk"])$I[""]=["type"=>"PRIMARY","columns"=>[$J["name"]],"lengths"=>[],"descs"=>[null]];}}$rm=get_key_vals("SELECT name, sql FROM sqlite_master WHERE type = 'index' AND tbl_name = ".q($S),$h);foreach(get_rows("PRAGMA index_list(".table($S).")",$h)as$J){$B=$J["name"];$v=["type"=>($J["unique"]?"UNIQUE":"INDEX")];$v["lengths"]=[];$v["descs"]=[];foreach(get_rows("PRAGMA index_info(".idf_escape($B).")",$h)as$il){$v["columns"][]=$il["name"];$v["descs"][]=null;}if(preg_match('~^CREATE( UNIQUE)? INDEX '.preg_quote(idf_escape($B).' ON '.idf_escape($S),'~').' \((.*)\)$~i',$rm[$B],$Lk)){preg_match_all('/("[^"]*+")+( DESC)?/',$Lk[2],$ah);foreach($ah[2]as$x=>$X){if($X)$v["descs"][$x]='1';}}if(!$I[""]||$v["type"]!="UNIQUE"||$v["columns"]!=$I[""]["columns"]||$v["descs"]!=$I[""]["descs"]||!preg_match("~^sqlite_~",$B))$I[$B]=$v;}return$I;}function
foreign_keys($S){$I=[];foreach(get_rows("PRAGMA foreign_key_list(".table($S).")")as$J){$q=&$I[$J["id"]];if(!$q)$q=$J;$q["source"][]=$J["from"];$q["target"][]=$J["to"];}return$I;}function
view($B){return["select"=>preg_replace('~^(?:[^`"[]+|`[^`]*`|"[^"]*")* AS\s+(?=\S)~iU','',get_val("SELECT sql FROM sqlite_master WHERE type = 'view' AND name = ".q($B)))];}function
collations(){return(isset($_GET["create"])?get_vals("PRAGMA collation_list",1):[]);}function
information_schema($k,$L=""){return
false;}function
error(){return
h(connection()->error);}function
check_sqlite_name($B){$Td="db|sdb|sqlite";$go=(connection()->extension=="PDO_SQLite"&&PHP_VERSION_ID>=80100?"file:[^?#%\\0]+\\.($Td)(\\?[^\\0]*)?|":"");if(!preg_match("~^($go(?!file:)[^\\0]*\\.($Td))\\z~",$B)){connection()->error=sprintf('Please use one of these file extensions: %s.',str_replace("|",", ",$Td));return
false;}return
true;}function
file_from_uri($B){return(preg_match('~^file:(//[^/]*)?(/(?=[a-zA-Z]:))?([^?]*)~',$B,$A)?$A[3]:$B);}function
create_database($k,$Gb){if(file_exists(file_from_uri($k))){connection()->error='File exists.';return
false;}if(!check_sqlite_name($k))return
false;try{$_=new
Db();$_->attach(server_parts(["path"=>$k]),'','');}catch(\Exception$Jd){connection()->error=$Jd->getMessage();return
false;}$_->query('PRAGMA encoding = "UTF-8"');$_->query('CREATE TABLE adminer (i)');$_->query('DROP TABLE adminer');return
true;}function
drop_databases(array$j){connection()->attach(server_parts(["path"=>":memory:"]),'','');foreach($j
as$k){if(!check_sqlite_name($k))return
false;if(!@unlink(file_from_uri($k))){connection()->error='File exists.';return
false;}}return
true;}function
rename_database($B,$Gb){if(!check_sqlite_name($B))return
false;connection()->attach(server_parts(["path"=>":memory:"]),'','');connection()->error='File exists.';return@rename(file_from_uri(DB),file_from_uri($B));}function
auto_increment(){return" PRIMARY KEY AUTOINCREMENT";}function
alter_table($S,$B,array$o,array$te,$f,$wd,$Gb,$La,$_j){$jo=($S==""||$te||$wd||$f!==null);foreach($o
as$n){if($n[0]!=""||!$n[1]||$n[2]||$n[1][5]){$jo=true;break;}}$b=[];$gj=[];foreach($o
as$n){if($n[1]){$b[]=($jo?$n[1]:"ADD ".implode($n[1]));if($n[0]!="")$gj[$n[0]]=$n[1][0];}}if(!$jo){foreach($b
as$X){if(!queries("ALTER TABLE ".table($S)." $X"))return
false;}if($S!=$B&&!queries("ALTER TABLE ".table($S)." RENAME TO ".table($B)))return
false;}elseif(!recreate_table($S,$B,$b,$gj,$te,$La,[],"","",$wd,$f))return
false;if($La){queries("BEGIN");queries("UPDATE sqlite_sequence SET seq = $La WHERE name = ".q($B));if(!connection()->affected_rows)queries("INSERT INTO sqlite_sequence (name, seq) VALUES (".q($B).", $La)");queries("COMMIT");}return
true;}function
recreate_table($S,$B,array$o,array$gj,array$te,$La="",$w=[],$ed="",$la="",$wd="",$f=null){if($S!=""){if(!$o){foreach(fields($S)as$x=>$n){if($w)$n["auto_increment"]=0;$o[]=process_field($n,$n);$gj[$x]=idf_escape($x);}}$fk=false;foreach($o
as$n){if($n[6])$fk=true;}$gd=[];foreach($w
as$x=>$X){if($X[2]=="DROP"){$gd[$X[1]]=true;unset($w[$x]);}}foreach(indexes($S)as$qg=>$v){$e=[];foreach($v["columns"]as$x=>$d){if(!$gj[$d])continue
2;$e[]=$gj[$d].($v["descs"][$x]?" DESC":"");}if(!$gd[$qg]){if($v["type"]!="PRIMARY"||!$fk)$w[]=[$v["type"],$qg,$e];}}foreach($w
as$x=>$X){if($X[0]=="PRIMARY"){unset($w[$x]);$te[]="  PRIMARY KEY (".implode(", ",$X[2]).")";}elseif(preg_match('~^sqlite_autoindex_~',$X[1])){unset($w[$x]);$te[]="  UNIQUE (".implode(", ",$X[2]).")";}}foreach(foreign_keys($S)as$qg=>$q){foreach($q["source"]as$x=>$d){if(!$gj[$d])continue
2;$q["source"][$x]=idf_unescape($gj[$d]);}if(!isset($te[" $qg"]))$te[]=" ".format_foreign_key($q);}queries("PRAGMA foreign_keys = 0");queries("PRAGMA legacy_alter_table = 1");queries("BEGIN");}$nb=[];$Ob=[];foreach($o
as$n){if(preg_match('~GENERATED~',$n[3]))unset($gj[array_search($n[0],$gj)]);if(preg_match("~^ COMMENT ('.*')$~s",$n[5],$A))$Ob[count($nb)]=idf_unescape($A[1]);unset($n[5]);$nb[]="  ".implode($n);}$nb=array_merge($nb,array_values(array_filter($te)));foreach(driver()->checkConstraints($S)as$x=>$rb){if($x!=$ed)$nb[]=" ".($x!=$rb?" CONSTRAINT ".idf_escape($x):"")." CHECK ($rb)";}if($la)$nb[]="  $la";$gn=($S!=""&&$S==$B?"adminer_$B":$B);if($S!=""&&(!$wd||$f===null)){$Q=table_status1($S);$wd=$wd?:idx($Q,"Engine");$f=($f===null?idx($Q,"Comment",""):$f);}$Pg=function($in){return($in!=""?" -- ".preg_replace('~[\r\n]+~',' ',$in):"");};$i="CREATE TABLE ".table($gn)." (".$Pg($f)."\n";foreach($nb
as$s=>$mb)$i
.=$mb.($s<count($nb)-1?",":"").$Pg(idx($Ob,$s))."\n";if(!queries("$i)".($wd!="table"&&in_array($wd,driver()->engines())?" $wd":"")))return
false;if($S!=""){if($gj&&!queries("INSERT INTO ".table($gn)." (".implode(", ",$gj).") SELECT ".implode(", ",array_map('Adminer\idf_escape',array_keys($gj)))." FROM ".table($S)))return
false;$Jn=[];foreach(triggers($S)as$Hn=>$on){$Fn=trigger($Hn,$S);$Jn[]="CREATE TRIGGER ".idf_escape($Hn)." ".implode(" ",$on)." ON ".table($B)."\n$Fn[Statement]";}$La=$La?"":get_val("SELECT seq FROM sqlite_sequence WHERE name = ".q($S));if(!queries("DROP TABLE ".table($S))||($S==$B&&!queries("ALTER TABLE ".table($gn)." RENAME TO ".table($B)))||!alter_indexes($B,$w))return
false;if($La)queries("UPDATE sqlite_sequence SET seq = $La WHERE name = ".q($B));foreach($Jn
as$Fn){if(!queries($Fn))return
false;}if(get_rows("PRAGMA foreign_key_check(".table($B).")")){connection()->error="FOREIGN KEY constraint failed";return
false;}queries("COMMIT");queries("PRAGMA foreign_keys = 1");queries("PRAGMA legacy_alter_table = 0");}return
true;}function
index_sql($S,$V,$B,$e){return"CREATE $V ".($V!="INDEX"?"INDEX ":"").idf_escape($B!=""?$B:uniqid($S."_"))." ON ".table($S)." $e";}function
alter_indexes($S,$b){foreach($b
as$ek){if($ek[0]=="PRIMARY")return
recreate_table($S,$S,[],[],[],"",$b);}foreach(array_reverse($b)as$X){if(!queries($X[2]=="DROP"?"DROP INDEX ".idf_escape($X[1]):index_sql($S,$X[0],$X[1],"(".implode(", ",$X[2]).")")))return
false;}return
true;}function
truncate_tables(array$U){return
apply_queries("DELETE FROM",$U);}function
drop_views(array$Co){return
apply_queries("DROP VIEW",$Co);}function
drop_tables(array$U){return
apply_queries("DROP TABLE",$U);}function
move_tables(array$U,array$Co,$cn){return
false;}function
trigger($B,$S){if($B=="")return["Statement"=>"BEGIN\n\t;\nEND"];$u='(?:[^`"\s]+|`[^`]*`|"[^"]*")+';$In=trigger_options();preg_match("~^CREATE\\s+TRIGGER\\s*$u\\s*(".implode("|",$In["Timing"]).")\\s+([a-z]+)(?:\\s+OF\\s+($u))?\\s+ON\\s*$u\\s*(?:FOR\\s+EACH\\s+ROW\\s+)?(.*)~is",get_val("SELECT sql FROM sqlite_master WHERE type = 'trigger' AND name = ".q($B)),$A);if(!$A)return[];$si=$A[3];return["Timing"=>strtoupper($A[1]),"Event"=>strtoupper($A[2]).($si?" OF":""),"Of"=>idf_unescape($si),"Trigger"=>$B,"Statement"=>$A[4],];}function
triggers($S){$I=[];$In=trigger_options();foreach(get_rows("SELECT * FROM sqlite_master WHERE type = 'trigger' AND tbl_name = ".q($S))as$J){preg_match('~^CREATE\s+TRIGGER\s*(?:[^`"\s]+|`[^`]*`|"[^"]*")+\s*('.implode("|",$In["Timing"]).')\s*(.*?)\s+ON\b~i',$J["sql"],$A);$I[$J["name"]]=[$A[1],$A[2]];}return$I;}function
trigger_options(){return["Timing"=>["BEFORE","AFTER","INSTEAD OF"],"Event"=>["INSERT","UPDATE","UPDATE OF","DELETE"],"Type"=>["FOR EACH ROW"],];}function
last_id($H){return
get_val("SELECT LAST_INSERT_ROWID()");}function
explain(Db$g,$G){return$g->query("EXPLAIN QUERY PLAN $G");}function
found_rows(array$T,array$Z){}function
types($Td=false){return[];}function
create_sql($S,$La,$Am){$I=get_val("SELECT sql FROM sqlite_master WHERE type IN ('table', 'view') AND name = ".q($S));foreach(indexes($S)as$B=>$v){if($B==''||$v['type']=='FULLTEXT')continue;$I
.=";\n\n".index_sql($S,$v['type'],$B,"(".implode(", ",array_map('Adminer\idf_escape',$v['columns'])).")");}return$I;}function
truncate_sql($S){return"DELETE FROM ".table($S);}function
use_sql($vc,$Am=""){return"";}function
trigger_sql($S){return
implode(get_vals("SELECT sql || ';;\n' FROM sqlite_master WHERE type = 'trigger' AND tbl_name = ".q($S)));}function
show_variables(){$I=[];foreach(get_rows("PRAGMA pragma_list")as$J){$B=$J["name"];if($B!="pragma_list"&&$B!="compile_options"){$I[$B]=[$B,''];foreach(get_rows("PRAGMA $B")as$J)$I[$B][1].=implode(", ",$J)."\n";}}return$I;}function
show_status(){$I=[];foreach(get_vals("PRAGMA compile_options")as$Pi)$I[]=explode("=",$Pi,2)+['',''];return$I;}function
convert_field(array$n){}function
unconvert_field(array$n,$I){return$I;}function
support($Yd){return
preg_match('~^(check|columns|comment|database|drop_col|dump|fast_status|indexes|descidx|move_col|sql|status|table|transaction_ddl|trigger|variables|view|view_trigger)$~',$Yd);}}add_driver("mssql","MS SQL");if(isset($_GET["mssql"])){define('Adminer\DRIVER',"mssql");if(extension_loaded("sqlsrv")&&$_GET["ext"]!="pdo"){class
Db
extends
SqlDb{var$extension="SQLSRV";var$timeout=0;private$link,$result,$warnings,$transaction=false;private$query_timeout=0;private
function
get_error(){$this->error="";foreach(sqlsrv_errors()as$m){$this->errno=$m["code"];$this->error
.="$m[message]\n";}$this->error=rtrim($this->error);}function
attach(array$N,$W,#[\SensitiveParameter]
$E){sqlsrv_configure("WarningsReturnAsErrors",0);$Vb=["UID"=>$W,"PWD"=>$E,"CharacterSet"=>"UTF-8","ReturnDatesAsStrings"=>true];if(isset($_GET["sql"])&&!self::$instance)$Vb["MultipleActiveResultSets"]=false;$tm=adminer()->connectSsl();if(isset($tm["Encrypt"]))$Vb["Encrypt"]=$tm["Encrypt"];if(isset($tm["TrustServerCertificate"]))$Vb["TrustServerCertificate"]=$tm["TrustServerCertificate"];$k=adminer()->database();if($k!="")$Vb["Database"]=$k;$Rj=$N["port"];$this->link=@sqlsrv_connect($N["host"].($Rj?",$Rj":""),$Vb);if($this->link){$Nf=sqlsrv_server_info($this->link);$this->server_info=$Nf['SQLServerVersion'];}else$this->get_error();return($this->link?'':$this->error);}function
quote($R){return
unicode_prefix($R)."'".str_replace("'","''",$R)."'";}function
select_db($vc){return$this->query(use_sql($vc));}function
query($G,$Rn=false){$H=$this->execute($G);$this->error="";if(!$H){$this->get_error();return
false;}return$this->store_result($H);}function
multi_query($G){$this->result=$this->execute($G);$this->error="";if(!$this->result){$this->get_error();return
false;}return
true;}private
function
execute($G){return
adminer()->executeQuery($G,function()use($G){return
sqlsrv_query($this->link,$G,[],$this->options());});}private
function
options(){$I=["QueryTimeout"=>($this->timeout?:$this->query_timeout)];$this->timeout=0;return$I;}function
timeout($Jh){$this->query_timeout=(int)ceil($Jh/1000);return
true;}function
store_result($H=null){if(!$H)$H=$this->result;if(!$H)return
false;$this->warnings=sqlsrv_errors(SQLSRV_ERR_WARNINGS);if(sqlsrv_field_metadata($H))return
new
Result($H);$this->affected_rows=sqlsrv_rows_affected($H);return
true;}function
next_result(){if(!$this->result)return
false;$I=sqlsrv_next_result($this->result);if($I===false){$this->get_error();$this->result=null;return
true;}return!!$I;}function
warnings(){$I=[];foreach((array)$this->warnings
as$Fo)$I[]=$Fo["message"];return$I;}function
inTransaction(){return$this->transaction||(isset($_GET["sql"])&&get_val("SELECT @@TRANCOUNT",0,$this));}private
function
transaction_command($G,$r){return
adminer()->executeQuery($G,function()use($r){return$r($this->link);});}function
begin(){$this->transaction=$this->transaction_command("BEGIN",'sqlsrv_begin_transaction');if(!$this->transaction)$this->get_error();return$this->transaction;}function
commit(){if($this->transaction&&!$this->transaction_command("COMMIT",'sqlsrv_commit')){$this->get_error();return
false;}$this->transaction=false;return
true;}function
rollback(){if(!$this->transaction&&isset($_GET["sql"]))return!!$this->query("IF @@TRANCOUNT > 0 ROLLBACK");if($this->transaction&&!$this->transaction_command("ROLLBACK",'sqlsrv_rollback')){$this->get_error();return
false;}$this->transaction=false;return
true;}}class
Result{var$num_rows;private$result,$offset=0,$fields;function
__construct($H){$this->result=$H;}function
fetch_assoc(){return
sqlsrv_fetch_array($this->result,SQLSRV_FETCH_ASSOC);}function
fetch_row(){return
sqlsrv_fetch_array($this->result,SQLSRV_FETCH_NUMERIC);}function
fetch_field(){if(!$this->fields)$this->fields=sqlsrv_field_metadata($this->result);$Qn=[-155=>"datetimeoffset","time",-152=>"xml","varbinary","sql_variant",-11=>"uniqueidentifier","ntext","nvarchar","nchar","bit","tinyint","bigint","image","varbinary","binary","text",1=>"char","numeric","decimal","int","smallint","float","real","float",12=>"varchar",91=>"date","time","datetime",];$n=$this->fields[$this->offset++];$I=new
\stdClass;$I->name=$n["Name"];$I->native_type=idx($Qn,$n["Type"],"");return$I;}}function
last_id($H){return(string)get_val("SELECT SCOPE_IDENTITY()");}function
explain(Db$g,$G){$g->query("SET SHOWPLAN_ALL ON");$I=$g->query($G);$g->query("SET SHOWPLAN_ALL OFF");return$I;}}else{abstract
class
MssqlDb
extends
PdoDb{function
quote($R){return
unicode_prefix($R).parent::quote($R);}function
select_db($vc){return$this->query(use_sql($vc));}function
lastInsertId(){return$this->pdo->lastInsertId();}function
inTransaction(){return
parent::inTransaction()||(isset($_GET["sql"])&&get_val("SELECT @@TRANCOUNT"));}function
rollback(){return(parent::inTransaction()||!isset($_GET["sql"])?parent::rollback():!!$this->query("IF @@TRANCOUNT > 0 ROLLBACK"));}function
warnings(){$H=$this->multi;if(!is_object($H))return[];$m=$H->errorInfo();return[(string)$m[2]];}}function
last_id($H){return
connection()->lastInsertId();}function
explain(Db$g,$G){}if(extension_loaded("pdo_sqlsrv")){class
Db
extends
MssqlDb{var$extension="PDO_SQLSRV";var$timeout=0;private$query_timeout=0;function
attach(array$N,$W,#[\SensitiveParameter]
$E){$Rj=$N["port"];$id="sqlsrv:Server=$N[host]".($Rj?",$Rj":"").(isset($_GET["sql"])&&!self::$instance?";MultipleActiveResultSets=0":"");$tm=adminer()->connectSsl();foreach(["Encrypt","TrustServerCertificate"]as$x){if(isset($tm[$x]))$id
.=";$x=".($tm[$x]?1:0);}return$this->dsn($id,$W,$E,[\PDO::SQLSRV_ATTR_DIRECT_QUERY=>true]);}function
query($G,$Rn=false){if(!$this->timeout)return
parent::query($G,$Rn);$this->pdo->setAttribute(\PDO::SQLSRV_ATTR_QUERY_TIMEOUT,$this->timeout);$this->timeout=0;$I=parent::query($G,$Rn);$this->pdo->setAttribute(\PDO::SQLSRV_ATTR_QUERY_TIMEOUT,$this->query_timeout);return$I;}function
timeout($Jh){$this->query_timeout=(int)ceil($Jh/1000);return$this->pdo->setAttribute(\PDO::SQLSRV_ATTR_QUERY_TIMEOUT,$this->query_timeout);}}}elseif(extension_loaded("pdo_dblib")){class
Db
extends
MssqlDb{var$extension="PDO_DBLIB";function
attach(array$N,$W,#[\SensitiveParameter]
$E){$Rj=$N["port"];$bm=$N["socket"];$Ri=[1001=>0,1002=>true,];$I=$this->dsn("dblib:charset=utf8;host=$N[host]".($Rj!=""?";port=$Rj":($bm!=""?";unix_socket=$bm":"")),$W,$E,$Ri);if(!$I){$this->query("SET ANSI_NULLS, QUOTED_IDENTIFIER, CONCAT_NULL_YIELDS_NULL, ANSI_WARNINGS, ANSI_PADDING ON");$this->server_info=get_val("SELECT CAST(SERVERPROPERTY('ProductVersion') AS varchar(20))",0,$this);}return$I;}}}}class
Driver
extends
SqlDriver{static$extensions=["SQLSRV","PDO_SQLSRV","PDO_DBLIB"];static$jush="mssql";static$serverSocket=true;var$insertFunctions=["date|time"=>"getdate"];var$editFunctions=["int|decimal|real|float|money|datetime"=>"+/-","char|text"=>"+",];var$functions=["len","lower","round","upper"];var$grouping=["avg","count","count distinct","max","min","sum"];var$generated=["PERSISTED","VIRTUAL"];var$onActions="NO ACTION|CASCADE|SET NULL|SET DEFAULT";var$inout="|OUTPUT";function
operators($Km){return["=","<",">","<=",">=","!=","LIKE","LIKE %%","IN","BETWEEN","IS NULL","NOT LIKE","NOT IN","IS NOT NULL"];}static
function
connect($N,$W,#[\SensitiveParameter]
$E){if($N=="")$N="localhost:1433";return
parent::connect($N,$W,$E);}function
select($S,array$M,array$Z,array$Ne,array$C=[],$z=1,$D=0,$gk=false){if($D&&!$C)$C=["(SELECT NULL)"];return
parent::select($S,$M,$Z,$Ne,$C,$z,$D,$gk);}function
__construct(Db$g){parent::__construct($g);$this->types=['Numbers'=>["tinyint"=>3,"smallint"=>5,"int"=>10,"bigint"=>20,"bit"=>1,"decimal"=>0,"numeric"=>0,"real"=>12,"float"=>53,"smallmoney"=>10,"money"=>20,"vector"=>0,],'Date and time'=>["date"=>10,"smalldatetime"=>19,"datetime"=>23,"datetime2"=>19,"time"=>8,"datetimeoffset"=>26],'Strings'=>["char"=>8000,"varchar"=>8000,"text"=>2147483647,"nchar"=>4000,"nvarchar"=>4000,"ntext"=>1073741823,"uniqueidentifier"=>36,"xml"=>2147483647,"json"=>2147483647,"sql_variant"=>8000,"hierarchyid"=>892,],'Binary'=>["binary"=>8000,"varbinary"=>8000,"image"=>2147483647],'Geometry'=>["geometry"=>0,"geography"=>0],];}function
types(){$Xn=$this->unknownTypes();return
parent::types()+array_fill_keys($Xn,0);}function
structuredTypes(){$Xn=$this->unknownTypes();return
array_merge(parent::structuredTypes(),$Xn);}private
function
unknownTypes(){static$I;if($I===null){$I=[];$Qn=array_flip(get_vals("SELECT name FROM sys.types WHERE is_user_defined = 0 ORDER BY name"));if($Qn){foreach($this->types
as$Ne=>$Qe){foreach($Qe
as$V=>$y){if(isset($Qn[$V]))unset($Qn[$V]);else
unset($this->types[$Ne][$V]);}if(!$this->types[$Ne])unset($this->types[$Ne]);}$I=array_keys($Qn);}}return$I;}function
typeName(\stdClass$n){return
idx((array)$n,'sqlsrv:decl_type',parent::typeName($n));}function
insertUpdate($S,array$K,array$ek){$o=fields($S);$co=[];$Z=[];$O=reset($K);$e="c".implode(", c",range(1,count($O)));$eb=0;$Tf=[];foreach($O
as$x=>$X){$eb++;$B=idf_unescape($x);if(!$o[$B]["auto_increment"])$Tf[$x]="c$eb";if(isset($ek[$B]))$Z[]="$x = c$eb";else$co[]="$x = c$eb";}$yo=[];foreach($K
as$O)$yo[]="(".implode(", ",$O).")";if($Z){$wf=queries("SET IDENTITY_INSERT ".table($S)." ON");$I=queries("MERGE ".table($S)." USING (VALUES\n\t".implode(",\n\t",$yo)."\n) AS source ($e) ON ".implode(" AND ",$Z).($co?"\nWHEN MATCHED THEN UPDATE SET ".implode(", ",$co):"")."\nWHEN NOT MATCHED THEN INSERT (".implode(", ",array_keys($wf?$O:$Tf)).") VALUES (".($wf?$e:implode(", ",$Tf)).");");if($wf)queries("SET IDENTITY_INSERT ".table($S)." OFF");}else$I=queries("INSERT INTO ".table($S)." (".implode(", ",array_keys($O)).") VALUES\n".implode(",\n",$yo));return$I;}function
begin(){remember_query("BEGIN TRANSACTION");return$this->conn->begin();}function
slowQuery($G,$nn){if($this->conn->extension!="PDO_DBLIB"){$this->conn->timeout=$nn;return$G;}}function
convertSearch($u,array$X,array$n){return
convert_field($n)?:(preg_match('~^(bit|n?text|xml|json|vector|uniqueidentifier|sql_variant|hierarchyid|geography|geometry)$~',$n["type"])?"CAST($u AS nvarchar(max))":$u);}function
quoteBinary($kl){return"0x".bin2hex($kl);}function
warnings(){$I=[];foreach($this->conn->warnings()as$sh){$sh=trim(preg_replace('~^(\[[^]]+])+~','',$sh));if($sh!="")$I[]=$sh;}return
nl_br(h(implode("\n",$I)));}function
tableHelp($B,$ig=false){$Qg=["sys"=>"catalog-views/sys-","INFORMATION_SCHEMA"=>"information-schema-views/",];$_=$Qg[get_schema()];if($_)return"relational-databases/system-$_".preg_replace('~_~','-',strtolower($B))."-transact-sql";}function
quoteStart(){return'\[|'.parent::quoteStart();}function
quoteEnd($P){return($P=='['?'(]])|](?!\z)':parent::quoteEnd($P));}function
isSystem($k,$L=""){return($L!=""?information_schema($k,$L)||preg_match('~^(guest|db_(owner|accessadmin|securityadmin|ddladmin|backupoperator|(deny)?data(reader|writer)))$~',$L):in_array($k,["master","tempdb","model","msdb"]));}}function
unicode_prefix($R){return(strlen($R)!=utf8_length($R)?"N":"");}function
idf_escape($u){return"[".str_replace("]","]]",$u)."]";}function
table($u){return($_GET["ns"]!=""?idf_escape($_GET["ns"]).".":"").idf_escape($u);}function
get_databases($re){return
get_vals("SELECT name FROM sys.databases WHERE name NOT IN ('master', 'tempdb', 'model', 'msdb')");}function
limit($G,$Z,$z,$xi=0,$Dl=" "){return($xi?" $G$Z$Dl"."OFFSET $xi ROWS FETCH NEXT $z ROWS ONLY":($z?" TOP ($z)":"")." $G$Z");}function
limit1($S,$G,$Z,$Dl="\n"){return
limit($G,$Z,1,0,$Dl);}function
db_collation($k,array$Hb){static$I;if($I===null)$I=get_key_vals("SELECT name, collation_name FROM sys.databases");return$I[$k];}function
logged_user(){return
get_val("SELECT SUSER_NAME()");}function
tables_list(){return
get_key_vals("SELECT name, type_desc FROM sys.all_objects WHERE schema_id = SCHEMA_ID(".q(get_schema()).") AND type IN ('S', 'U', 'V') ORDER BY name");}function
count_tables(array$j){$I=[];foreach($j
as$k){connection()->select_db($k);$I[$k]=get_val("SELECT COUNT(*) FROM INFORMATION_SCHEMA.TABLES");}return$I;}function
table_status($B="",$Xd=false){$I=[];$Zl=[];foreach(($Xd?[]:get_rows("SELECT object_id, SUM(CASE WHEN index_id < 2 THEN row_count ELSE 0 END) AS [Rows],
SUM(CASE WHEN index_id < 2 THEN used_page_count ELSE 0 END) * 8192 AS Data_length,
SUM(CASE WHEN index_id > 1 THEN used_page_count ELSE 0 END) * 8192 AS Index_length,
SUM(reserved_page_count - used_page_count) * 8192 AS Data_free
FROM sys.dm_db_partition_stats".($B!=""?"
WHERE object_id = OBJECT_ID(".q(table($B)).")":"")."
GROUP BY object_id",null,""))as$J){$ri=$J["object_id"];unset($J["object_id"]);$Zl[$ri]=$J;}foreach(get_rows("SELECT ao.object_id, ao.name AS Name, ao.type_desc AS Engine,
	(SELECT cast(value as varchar(max)) FROM fn_listextendedproperty('MS_Description', 'SCHEMA', schema_name(schema_id), 'TABLE', ao.name, null, null)) AS Comment,
	CASE WHEN EXISTS (SELECT 1 FROM sys.indexes i WHERE i.object_id = ao.object_id AND i.is_disabled = 1) THEN 1 END AS invalid_index
FROM sys.all_objects AS ao
WHERE schema_id = SCHEMA_ID(".q(get_schema()).") AND type IN ('S', 'U', 'V') ".($B!=""?"AND name = ".q($B):"ORDER BY name"))as$J){$ri=$J["object_id"];unset($J["object_id"]);$I[$J["Name"]]=$J+idx($Zl,$ri,[]);}return$I;}function
is_view(array$T){return$T["Engine"]=="VIEW";}function
fk_support(array$T){return
true;}function
type_length($V,array$J){return(preg_match("~char|binary~",$V)?($J["max_length"]==-1?"max":intval($J["max_length"])/($V[0]=='n'?2:1)):($V=="decimal"?"$J[precision],$J[scale]":(preg_match('~^(datetime2|datetimeoffset|time)$~',$V)?$J["scale"]:($V=="vector"?(intval($J["max_length"])-8)/4:""))));}function
fields($S){$Ob=get_key_vals("SELECT objname, cast(value as varchar(max)) FROM fn_listextendedproperty('MS_DESCRIPTION', 'schema', ".q(get_schema()).", 'table', ".q($S).", 'column', NULL)");$I=[];$Lm=get_val("SELECT object_id FROM sys.all_objects WHERE schema_id = SCHEMA_ID(".q(get_schema()).") AND type IN ('S', 'U', 'V') AND name = ".q($S));foreach(get_rows("SELECT c.max_length, c.precision, c.scale, c.name, c.is_nullable, c.is_identity, c.collation_name,
	COALESCE(bt.name, t.name) type, d.definition [default], d.name default_constraint, i.is_primary_key
FROM sys.all_columns c
JOIN sys.types t ON c.user_type_id = t.user_type_id
LEFT JOIN sys.types bt ON t.system_type_id = bt.user_type_id AND t.is_user_defined = 1
LEFT JOIN sys.default_constraints d ON c.default_object_id = d.object_id
LEFT JOIN sys.index_columns ic ON c.object_id = ic.object_id AND c.column_id = ic.column_id
LEFT JOIN sys.indexes i ON ic.object_id = i.object_id AND ic.index_id = i.index_id
WHERE c.object_id = ".q($Lm))as$J){$V=$J["type"];$y=type_length($V,$J);$l=$J["default"];$Cc=false;if(preg_match("~^\\(N?('(?:[^']|'')*')\\)$~s",$l,$A))$l=idf_unescape($A[1]);elseif(preg_match('~^\(\(([-+]?[\d.]+)\)\)$~',$l,$A))$l=$A[1];elseif($l!==null){$l=preg_replace('~^\((.*)\)$~s','\1',$l);$Cc=true;}$I[$J["name"]]=["field"=>$J["name"],"full_type"=>$V.($y!=""?"($y)":""),"type"=>$V,"length"=>$y,"default"=>$l,"default_sql"=>$Cc,"default_constraint"=>$J["default_constraint"],"null"=>$J["is_nullable"],"auto_increment"=>$J["is_identity"],"collation"=>$J["collation_name"],"privileges"=>($V=="timestamp"?["select"=>1,"where"=>1,"order"=>1]:["insert"=>1,"select"=>1,"update"=>1,"where"=>1,"order"=>1]),"primary"=>$J["is_primary_key"],"comment"=>$Ob[$J["name"]],];}foreach(get_rows("SELECT * FROM sys.computed_columns WHERE object_id = ".q($Lm))as$J){$I[$J["name"]]["generated"]=($J["is_persisted"]?"PERSISTED":"VIRTUAL");$I[$J["name"]]["default"]=$J["definition"];}return$I;}function
indexes($S,$h=null){$I=[];foreach(get_rows("SELECT i.name, key_ordinal, is_unique, is_primary_key, is_disabled, c.name AS column_name, is_descending_key
FROM sys.indexes i
INNER JOIN sys.index_columns ic ON i.object_id = ic.object_id AND i.index_id = ic.index_id
INNER JOIN sys.columns c ON ic.object_id = c.object_id AND ic.column_id = c.column_id
WHERE OBJECT_NAME(i.object_id) = ".q($S),$h)as$J){$B=$J["name"];$I[$B]["type"]=($J["is_primary_key"]?"PRIMARY":($J["is_unique"]?"UNIQUE":"INDEX"));$I[$B]["lengths"]=[];$I[$B]["invalid"]=!!$J["is_disabled"];$I[$B]["columns"][$J["key_ordinal"]]=$J["column_name"];$I[$B]["descs"][$J["key_ordinal"]]=($J["is_descending_key"]?'1':null);}return$I;}function
view($B){return["select"=>preg_replace('~^(?:[^[]|\[[^]]*])*\s+AS\s+~isU','',get_val("SELECT VIEW_DEFINITION FROM INFORMATION_SCHEMA.VIEWS WHERE TABLE_SCHEMA = SCHEMA_NAME() AND TABLE_NAME = ".q($B)))];}function
collations(){$I=[];foreach(get_vals("SELECT name FROM fn_helpcollations()")as$Gb)$I[preg_replace('~_.*~','',$Gb)][]=$Gb;return$I;}function
information_schema($k,$L=""){return
in_array($L!=""?$L:get_schema(),["INFORMATION_SCHEMA","sys"]);}function
error(){return
nl_br(h(preg_replace('~^(\[[^]]*])+~m','',connection()->error)));}function
create_database($k,$Gb){return
queries("CREATE DATABASE ".idf_escape($k).(preg_match('~^[a-z0-9_]+$~i',$Gb)?" COLLATE $Gb":""));}function
drop_databases(array$j){return!!queries("DROP DATABASE ".implode(", ",array_map('Adminer\idf_escape',$j)));}function
rename_database($B,$Gb){if(preg_match('~^[a-z0-9_]+$~i',$Gb))queries("ALTER DATABASE ".idf_escape(DB)." COLLATE $Gb");queries("ALTER DATABASE ".idf_escape(DB)." MODIFY NAME = ".idf_escape($B));return
true;}function
auto_increment(){return" IDENTITY".($_POST["Auto_increment"]!=""?"(".number($_POST["Auto_increment"]).",1)":"")." PRIMARY KEY";}function
alter_table($S,$B,array$o,array$te,$f,$wd,$Gb,$La,$_j){$b=[];$Ob=[];$cj=fields($S);foreach($o
as$n){$d=idf_escape($n[0]);$X=$n[1];if(!$X)$b["DROP"][]=" COLUMN $d";else{$aj=idx($cj[$n[0]],"comment");if($X[5]!=($aj!=""?" COMMENT ".q($aj):""))$Ob[idf_unescape($X[0])]=[$aj!="",substr($X[5],9)];unset($X[5]);if(preg_match('~ AS ~',$X[3]))unset($X[1],$X[2]);if($n[0]=="")$b["ADD"][]="\n  ".implode("",$X).($S==""?str_replace(" FOREIGN KEY ($X[0])","",$te[$X[0]]):"");else{$l=$X[3];unset($X[3]);unset($X[6]);if($d!=$X[0])queries("EXEC sp_rename ".q(table($S).".$d").", ".q(idf_unescape($X[0])).", 'COLUMN'");$b["ALTER COLUMN ".implode("",$X)][]="";$bj=$cj[$n[0]];if(default_value($bj)!=$l){if($bj["default"]!==null)$b["DROP"][]=" ".idf_escape($bj["default_constraint"]);if($l)$b["ADD"][]="\n $l FOR $d";}}}}if($S==""){$ka=(array)$b["ADD"];foreach($te
as$x=>$X){if(!is_string($x))$ka[]="\n$X";}if(!queries("CREATE TABLE ".table($B)." (".implode(",",$ka)."\n)"))return
false;}else{if($S!=$B)queries("EXEC sp_rename ".q(table($S)).", ".q($B));if($te)$b[""]=$te;foreach($b
as$x=>$X){if(!queries("ALTER TABLE ".table($B)." $x".implode(",",$X)))return
false;}}$nk="@name = N'MS_Description', @level0type = N'Schema', @level0name = ".q(get_schema()).", @level1type = N'Table', @level1name = ".q($B);foreach($Ob
as$x=>$X){list($dd,$Mb)=$X;$ok="$nk, @level2type = N'Column', @level2name = ".q($x);if($dd)queries("EXEC sp_dropextendedproperty $ok");if($Mb!="")queries("EXEC sp_addextendedproperty $ok, @value = $Mb");}if($f!==null){if(idx(table_status1($B),"Comment")!="")queries("EXEC sp_dropextendedproperty $nk");if($f!="")queries("EXEC sp_addextendedproperty $nk, @value = ".q($f));}return
true;}function
alter_indexes($S,$b){$v=[];$dd=[];$rk=[];foreach($b
as$X){if($X[2]=="DROP"){if($X[0]=="PRIMARY"||($X[0]=="UNIQUE"&&get_val("SELECT is_unique_constraint FROM sys.indexes WHERE object_id = OBJECT_ID(".q(table($S)).") AND name = ".q($X[1]))))$dd[]=idf_escape($X[1]);else$v[]=idf_escape($X[1])." ON ".table($S);}else$rk[]=($X[0]!="PRIMARY"?"CREATE $X[0] ".($X[0]!="INDEX"?"INDEX ":"").idf_escape($X[1]!=""?$X[1]:uniqid($S."_"))." ON ".table($S):"ALTER TABLE ".table($S)." ADD PRIMARY KEY")." (".implode(", ",$X[2]).")";}if($dd)array_unshift($rk,"ALTER TABLE ".table($S)." DROP ".implode(", ",$dd));if($v)array_unshift($rk,"DROP INDEX ".implode(", ",$v));foreach($rk
as$G){if(!queries($G))return
false;}return
true;}function
found_rows(array$T,array$Z){}function
foreign_keys($S){$I=[];$Hi=["CASCADE","NO ACTION","SET NULL","SET DEFAULT"];$L=get_schema();foreach(get_rows("EXEC sp_fkeys @fktable_name = ".q($S).", @fktable_owner = ".q($L))as$J){$q=&$I[$J["FK_NAME"]];$q["db"]=($J["PKTABLE_QUALIFIER"]==DB?"":$J["PKTABLE_QUALIFIER"]);$q["ns"]=($J["PKTABLE_OWNER"]==$L?"":$J["PKTABLE_OWNER"]);$q["table"]=$J["PKTABLE_NAME"];$q["on_update"]=$Hi[$J["UPDATE_RULE"]];$q["on_delete"]=$Hi[$J["DELETE_RULE"]];$q["source"][]=$J["FKCOLUMN_NAME"];$q["target"][]=$J["PKCOLUMN_NAME"];}return$I;}function
truncate_tables(array$U){return
apply_queries("TRUNCATE TABLE",$U);}function
drop_views(array$Co){return
queries("DROP VIEW ".implode(", ",array_map('Adminer\table',$Co)));}function
drop_tables(array$U){return
queries("DROP TABLE ".implode(", ",array_map('Adminer\table',$U)));}function
move_tables(array$U,array$Co,$cn){return
apply_queries("ALTER SCHEMA ".idf_escape($cn)." TRANSFER",array_merge($U,$Co));}function
trigger($B,$S){if($B=="")return[];$K=get_rows("SELECT s.name [Trigger],
CASE WHEN OBJECTPROPERTY(s.id, 'ExecIsInsertTrigger') = 1 THEN 'INSERT'
	WHEN OBJECTPROPERTY(s.id, 'ExecIsUpdateTrigger') = 1 THEN 'UPDATE'
	WHEN OBJECTPROPERTY(s.id, 'ExecIsDeleteTrigger') = 1 THEN 'DELETE' END [Event],
CASE WHEN OBJECTPROPERTY(s.id, 'ExecIsInsteadOfTrigger') = 1 THEN 'INSTEAD OF' ELSE 'AFTER' END [Timing],
c.text
FROM sysobjects s
JOIN syscomments c ON s.id = c.id
WHERE s.xtype = 'TR' AND s.name = ".q($B));$I=reset($K);if($I)$I["Statement"]=preg_replace('~^.+\s+AS\s+~isU','',$I["text"]);return($I?:[]);}function
triggers($S){$I=[];foreach(get_rows("SELECT sys1.name,
CASE WHEN OBJECTPROPERTY(sys1.id, 'ExecIsInsertTrigger') = 1 THEN 'INSERT'
	WHEN OBJECTPROPERTY(sys1.id, 'ExecIsUpdateTrigger') = 1 THEN 'UPDATE'
	WHEN OBJECTPROPERTY(sys1.id, 'ExecIsDeleteTrigger') = 1 THEN 'DELETE' END [Event],
CASE WHEN OBJECTPROPERTY(sys1.id, 'ExecIsInsteadOfTrigger') = 1 THEN 'INSTEAD OF' ELSE 'AFTER' END [Timing]
FROM sysobjects sys1
JOIN sysobjects sys2 ON sys1.parent_obj = sys2.id
WHERE sys1.xtype = 'TR' AND sys2.name = ".q($S))as$J)$I[$J["name"]]=[$J["Timing"],$J["Event"]];return$I;}function
trigger_options(){return["Timing"=>["AFTER","INSTEAD OF"],"Event"=>["INSERT","UPDATE","DELETE"],"Type"=>["AS"],];}function
routine($B,$V){$Fc=get_val("SELECT m.definition
FROM sys.objects o
JOIN sys.sql_modules m ON m.object_id = o.object_id
WHERE o.schema_id = SCHEMA_ID(".q(get_schema()).") AND o.name = ".q($B)." AND o.type = ".q($V=="PROCEDURE"?"P":"FN"));if(!$Fc)return[];preg_match('~^((?:[^[]|\[[^]]*])*\s+AS\s+)(?=\S)(.*)\z~isU',$Fc,$A);$ff=$A[1];$I=["definition"=>$A[2],"fields"=>[]];foreach(get_rows("SELECT p.name, TYPE_NAME(p.user_type_id) [type], p.max_length, p.precision, p.scale, p.is_output
FROM sys.parameters p
JOIN sys.objects o ON p.object_id = o.object_id
WHERE o.schema_id = SCHEMA_ID(".q(get_schema()).") AND o.name = ".q($B)."
ORDER BY p.parameter_id")as$J){$de=$J["type"];$y=type_length($de,$J);$n=["field"=>preg_replace('~^@~','',$J["name"]),"type"=>$de,"length"=>$y,"full_type"=>$de.($y!=""?"($y)":""),"null"=>true,"inout"=>($J["is_output"]?"OUTPUT":""),"default"=>($J["name"]!=""&&preg_match('~'.preg_quote($J["name"],"~").'\s(?:[^=,(\'@]|\([^)]*\))*=\s*(N?\'(?:[^\']|\'\')*+\'|[-+]?[\w.]+)~i',$ff,$A)?$A[1]:null),];if($n["field"]=="")$I["returns"]=$n;else$I["fields"][]=$n;}return$I;}function
routines(){return
get_rows("SELECT o.name SPECIFIC_NAME, o.name ROUTINE_NAME,
	CASE o.type WHEN 'P' THEN 'PROCEDURE' ELSE 'FUNCTION' END ROUTINE_TYPE, TYPE_NAME(p.user_type_id) DTD_IDENTIFIER
FROM sys.objects o
LEFT JOIN sys.parameters p ON o.object_id = p.object_id AND p.parameter_id = 0
WHERE o.schema_id = SCHEMA_ID(".q(get_schema()).") AND o.type IN ('P', 'FN')
ORDER BY o.name");}function
routine_languages(){return[];}function
routine_options($bl){return[];}function
routine_id($B,array$J){return
table($B);}function
schemas(){return
get_vals("SELECT name FROM sys.schemas");}function
get_schema(){if($_GET["ns"]!="")return$_GET["ns"];return
get_val("SELECT SCHEMA_NAME()");}function
set_schema($L,$h=null){$_GET["ns"]=$L;return!!get_val("SELECT 1 FROM sys.schemas WHERE name = ".q($L),0,$h);}function
schema_comment($L){return(string)get_val("SELECT CAST(value AS nvarchar(max)) FROM fn_listextendedproperty('MS_Description', 'SCHEMA', ".q($L).", NULL, NULL, NULL, NULL)");}function
set_schema_comment($L,$f){$nk="@name = N'MS_Description', @level0type = N'Schema', @level0name = ".q($L);return(schema_comment($L)==""||queries("EXEC sp_dropextendedproperty $nk"))&&($f==""||queries("EXEC sp_addextendedproperty $nk, @value = ".q($f)));}function
create_sql($S,$La,$Am){$Q=table_status1($S);if(is_view($Q)){$Bo=view($S);return"CREATE VIEW ".table($S)." AS $Bo[select]";}$nk="EXEC sp_addextendedproperty @name = N'MS_Description', @level0type = N'Schema', @level0name = ".q(get_schema()).", @level1type = N'Table', @level1name = ".q($S);$Ob=($Q["Comment"]!=""?";\n\n$nk, @value = ".q($Q["Comment"]):"");$o=[];$ek=false;foreach(fields($S)as$B=>$n){$X=process_field($n,$n);if($X[6])$ek=true;unset($X[5]);if($n["generated"])unset($X[1],$X[2]);$o[]=implode("",$X);if($n["comment"]!="")$Ob
.=";\n\n$nk, @level2type = N'Column', @level2name = ".q($B).", @value = ".q($n["comment"]);}foreach(indexes($S)as$B=>$v){if(!$ek||$v["type"]!="PRIMARY"){$e=[];foreach($v["columns"]as$x=>$X)$e[]=idf_escape($X).($v["descs"][$x]?" DESC":"");$B=idf_escape($B);$o[]=($v["type"]=="INDEX"?"INDEX $B":"CONSTRAINT $B ".($v["type"]=="UNIQUE"?"UNIQUE":"PRIMARY KEY"))." (".implode(", ",$e).")";}}foreach(driver()->checkConstraints($S)as$B=>$rb)$o[]="CONSTRAINT ".idf_escape($B)." CHECK ($rb)";return"CREATE TABLE ".table($S)." (\n\t".implode(",\n\t",$o)."\n)$Ob";}function
foreign_keys_sql($S){$o=[];foreach(foreign_keys($S)as$te)$o[]=ltrim(format_foreign_key($te));return($o?"ALTER TABLE ".table($S)." ADD\n\t".implode(",\n\t",$o).";\n\n":"");}function
truncate_sql($S){return"TRUNCATE TABLE ".table($S);}function
use_sql($vc,$Am=""){return"USE ".idf_escape($vc);}function
use_schema_sql($L,$Am){$B=idf_escape($L);$i="EXEC(".q("CREATE SCHEMA $B").")";$f=schema_comment($L);if($f!="")$i="BEGIN\n$i\nEXEC sp_addextendedproperty @name = N'MS_Description', @level0type = N'Schema', @level0name = ".q($L).", @value = ".q($f)."\nEND";return($Am=="DROP+CREATE"?"DROP SCHEMA IF EXISTS $B;\n":"")."IF SCHEMA_ID(".q($L).") IS NULL $i";}function
trigger_sql($S){$I="";foreach(triggers($S)as$B=>$Fn)$I
.=create_trigger(" ON ".table($S),trigger($B,$S)).";";return$I;}function
convert_field(array$n){if($n["type"]=="timestamp")return"CONVERT(varchar(18), CONVERT(binary(8), ".idf_escape($n["field"])."), 1)";}function
unconvert_field(array$n,$I){return($n["type"]=="timestamp"?"CONVERT(binary(8), $I, 1)":$I);}function
support($Yd){return
preg_match('~^(check|comment|columns|database|drop_col|dump|fast_status|indexes|descidx|procedure|routine|routine_default|scheme|sql|table|transaction_ddl|trigger|view|view_trigger)$~',$Yd);}}add_driver("oracle","Oracle");if(isset($_GET["oracle"])){define('Adminer\DRIVER',"oracle");function
easy_connect(array$N){return
url_host($N["host"]).($N["port"]!=""?":$N[port]":"").$N["path"];}if(extension_loaded("oci8")&&$_GET["ext"]!="pdo"){class
Db
extends
SqlDb{var$extension="OCI8";var$error_offset=0;var$timeout=0;private$link,$transaction=false;private$query_timeout=0;function
attach(array$N,$W,#[\SensitiveParameter]
$E){$this->link=@oci_new_connect($W,$E,easy_connect($N),"AL32UTF8");if($this->link){$this->server_info=oci_server_version($this->link);return'';}$m=oci_error();return($m?$m["message"]:'Unknown error.');}function
quote($R){return"'".str_replace("'","''",$R)."'";}function
select_db($vc){return$this->query("ALTER SESSION SET CURRENT_SCHEMA = ".idf_escape($vc));}function
query($G,$Rn=false){$H=oci_parse($this->link,$G);$this->error="";$this->error_offset=0;if(!$H){$m=oci_error($this->link);$this->errno=$m["code"];$this->error=$m["message"];return
false;}$nn=$this->timeout;$uk=$this->query_timeout;if($nn){$this->timeout=0;$this->timeout(1000*$nn);}$Dd=[];$I=adminer()->executeQuery($G,function()use($H,&$Dd){$Dd=php_errors(function()use($H,&$I){$I=oci_execute($H,($this->transaction?OCI_NO_AUTO_COMMIT:OCI_COMMIT_ON_SUCCESS));});return$I;});if($nn)$this->timeout($uk);if($Dd)$this->error=end($Dd);if(!$I){$m=oci_error($H);$this->error_offset=($m?$m["offset"]:0);}if($I){if(oci_num_fields($H))return
new
Result($H);$this->affected_rows=oci_num_rows($H);oci_free_statement($H);}return$I;}function
timeout($Jh){$this->query_timeout=$Jh;return
function_exists('oci_set_call_timeout')&&oci_set_call_timeout($this->link,$Jh);}function
inTransaction(){return$this->transaction;}function
begin(){$this->transaction=true;return
true;}function
commit(){return$this->end_transaction($this->transaction_command("COMMIT",'oci_commit'));}function
rollback(){return$this->end_transaction($this->transaction_command("ROLLBACK",'oci_rollback'));}private
function
transaction_command($G,$r){return
adminer()->executeQuery($G,function()use($r){return@$r($this->link);});}private
function
end_transaction($I){$this->transaction=false;if(!$I){$m=oci_error($this->link);$this->errno=$m["code"];$this->error=$m["message"];}return$I;}}class
Result{var$num_rows;private$result,$offset=1;function
__construct($H){$this->result=$H;}private
function
convert($J){foreach((array)$J
as$x=>$X){if(is_a($X,'OCILob')||is_a($X,'OCI-Lob'))$J[$x]=$X->load();}return$J;}function
fetch_assoc(){return$this->convert(oci_fetch_assoc($this->result));}function
fetch_row(){return$this->convert(oci_fetch_row($this->result));}function
fetch_field(){$d=$this->offset++;$I=new
\stdClass;$I->name=oci_field_name($this->result,$d);$V=oci_field_type($this->result,$d);$I->native_type=idx([100=>"binary_float","binary_double"],$V,$V);return$I;}}}elseif(extension_loaded("pdo_oci")){class
Db
extends
PdoDb{var$extension="PDO_OCI";var$timeout=0;private$query_timeout=0;function
attach(array$N,$W,#[\SensitiveParameter]
$E){return$this->dsn("oci:dbname=//".easy_connect($N).";charset=AL32UTF8",$W,$E);}function
select_db($vc){return$this->query("ALTER SESSION SET CURRENT_SCHEMA = ".idf_escape($vc));}function
query($G,$Rn=false){$nn=$this->timeout;if(!$nn)return
parent::query($G,$Rn);$uk=$this->query_timeout;$this->timeout=0;$this->timeout(1000*$nn);$I=parent::query($G,$Rn);$this->timeout($uk);return$I;}function
timeout($Jh){$this->query_timeout=$Jh;return$this->pdo->setAttribute(1004,$Jh);}}}class
Driver
extends
SqlDriver{static$extensions=["OCI8","PDO_OCI"];static$jush="oracle";static$serverPath=true;var$insertFunctions=["date"=>"current_date","timestamp"=>"current_timestamp",];var$editFunctions=["number|float|double"=>"+/-","date|timestamp"=>"+ interval/- interval","char|clob"=>"||",];var$functions=["length","lower","round","upper"];var$grouping=["avg","count","count distinct","max","min","sum"];function
operators($Km){return["=","<",">","<=",">=","!=","LIKE","LIKE %%","IN","BETWEEN","IS NULL","NOT LIKE","NOT IN","IS NOT NULL","SQL"];}static
function
connect($N,$W,#[\SensitiveParameter]
$E){$g=parent::connect($N,$W,$E);if(is_object($g))$g->query("ALTER SESSION SET CURSOR_SHARING = FORCE"." NLS_DATE_FORMAT = 'YYYY-MM-DD HH24:MI:SS'"." NLS_TIMESTAMP_FORMAT = 'YYYY-MM-DD HH24:MI:SS.FF'"." NLS_TIMESTAMP_TZ_FORMAT = 'YYYY-MM-DD HH24:MI:SS.FF TZH:TZM'");return$g;}function
__construct(Db$g){parent::__construct($g);$this->types=['Numbers'=>["number"=>38,"binary_float"=>12,"binary_double"=>21],'Date and time'=>["date"=>19,"timestamp"=>29,"interval year"=>12,"interval day"=>28],'Strings'=>["char"=>2000,"varchar2"=>4000,"nchar"=>2000,"nvarchar2"=>4000,"clob"=>4294967295,"nclob"=>4294967295],'Binary'=>["raw"=>2000,"long raw"=>2147483648,"blob"=>4294967295,"bfile"=>4294967296],'Geometry'=>["sdo_geometry"=>0],];}function
begin(){return$this->conn->begin();}function
slowQuery($G,$nn){$this->conn->timeout=$nn;return$G;}function
convertSearch($u,array$X,array$n){$V=$n["type"];$Ij=strpos($X["op"],"LIKE")!==false;if($V=="xmltype")return"XMLSERIALIZE(CONTENT $u AS VARCHAR2(4000))";if($V=="json")return"JSON_SERIALIZE($u)";if(preg_match('~^(date|timestamp)~',$V))return"TO_CHAR($u, 'YYYY-MM-DD HH24:MI:SS')";if(preg_match('~char~',$V)||(preg_match('~clob~',$V)&&$Ij))return$u;return(!$Ij&&preg_match(number_type(),$V)?$u:"TO_CHAR($u)");}function
quoteBinary($kl){return"HEXTORAW(".q(bin2hex($kl)).")";}function
typeName(\stdClass$n){return
strtolower(parent::typeName($n));}function
errorLine($G){$xi=(isset($this->conn->error_offset)?$this->conn->error_offset:0);return($xi?substr_count($G,"\n",0,min($xi,strlen($G)))+1:0);}function
tableHelp($B,$ig=false){if(DB=="SYS"){if(preg_match('~^G?V_\$(.+)~',$B,$A))return"refrn/V-$A[1].html";if(preg_match('~^(ALL|DBA|USER)_~',$B))return"refrn/$B.html";}}function
select($S,array$M,array$Z,array$Ne,array$C=[],$z=1,$D=0,$gk=false){if(in_array("*",$M)){$ec=[];$xe=false;foreach(fields($S)as$B=>$n){$Fa=convert_field($n);$xe=($xe||$Fa);$ec[]=($Fa?"$Fa AS ":"").idf_escape($B);}if($xe)$M=$ec;}return
parent::select($S,$M,$Z,$Ne,$C,$z,$D,$gk);}function
allFields(){$I=[];$K=get_rows('SELECT c.table_name "tab", c.column_name "field", c.data_type "type", c.nullable "nullable",
	c.data_precision "precision", c.data_scale "scale", c.char_col_decl_length "char_length"
FROM all_tab_columns c
WHERE '.where_owner("c.owner").'
ORDER BY c.table_name, c.column_id',$this->conn);foreach($K
as$J){$y=($J["precision"]==""&&$J["scale"]!=""?"*":$J["precision"]).",$J[scale]";$J["length"]=(strpos($J["type"],"(")?"":($y==","?$J["char_length"]:$y));$J["type"]=strtolower($J["type"]);$J["null"]=($J["nullable"]=="Y");$I[$J["tab"]][]=$J;}return$I;}}function
idf_escape($u){return'"'.str_replace('"','""',$u).'"';}function
table($u){return
idf_escape($u);}function
get_databases($re){$I=get_vals("SELECT username FROM all_users WHERE oracle_maintained = 'N' ORDER BY 1");return($I?:get_vals("SELECT username FROM all_users ORDER BY 1"));}function
limit($G,$Z,$z,$xi=0,$Dl=" "){return($xi?" * FROM (SELECT t.*, rownum AS rnum FROM (SELECT $G$Z) t WHERE rownum <= ".($z+$xi).") WHERE rnum > $xi":($z?" * FROM (SELECT $G$Z) WHERE rownum <= ".($z+$xi):" $G$Z"));}function
limit1($S,$G,$Z,$Dl="\n"){return" $G$Z";}function
db_collation($k,array$Hb){static$I;if($I===null)$I=get_val("SELECT value FROM nls_database_parameters WHERE parameter = 'NLS_CHARACTERSET'");return$I;}function
logged_user(){return
get_val("SELECT USER FROM DUAL");}function
where_owner($lj="owner"){return"$lj = ".q(DB);}function
views_table($e){return"(SELECT $e FROM all_views WHERE ".where_owner().")";}function
objects_table(){return"(SELECT object_name, DECODE(object_type, 'VIEW', 'view', 'table') object_type FROM all_objects WHERE ".where_owner()." AND object_type IN ('TABLE', 'VIEW'))";}function
tables_list(){return
get_key_vals("SELECT * FROM ".objects_table()." ORDER BY 1");}function
count_tables(array$j){$I=[];foreach($j
as$k)$I[$k]=get_val("SELECT COUNT(*) FROM all_objects WHERE object_type IN ('TABLE', 'VIEW') AND owner = ".q($k));return$I;}function
table_status($B="",$Xd=false){$I=[];$ql=q($B);if($Xd||$B!=""){foreach(get_rows('SELECT object_name "Name", object_type "Engine" FROM '.objects_table().($B!=""?" WHERE object_name = $ql":"").' ORDER BY 1')as$J)$I[$J["Name"]]=$J;return$I;}foreach(get_rows('SELECT t.table_name "Name", \'table\' "Engine", s.bytes "Data_length", i.bytes "Index_length", t.num_rows "Rows"
FROM all_tables t
LEFT JOIN (SELECT segment_name, SUM(bytes) bytes FROM user_segments WHERE segment_type LIKE \'TABLE%\' GROUP BY segment_name) s ON s.segment_name = t.table_name
LEFT JOIN (SELECT i.table_name, SUM(s.bytes) bytes FROM user_indexes i
	JOIN user_segments s ON s.segment_name = i.index_name AND s.segment_type LIKE \'INDEX%\' GROUP BY i.table_name) i ON i.table_name = t.table_name
WHERE '.where_owner("t.owner")."
UNION SELECT view_name, 'view', 0, 0, 0 FROM ".views_table("view_name")."
ORDER BY 1")as$J)$I[$J["Name"]]=$J;foreach(get_vals("SELECT table_name FROM all_indexes ai WHERE ".where_owner("table_owner")." AND (status = 'UNUSABLE'
	OR EXISTS (SELECT 1 FROM all_ind_partitions aip WHERE aip.index_owner = ai.owner AND aip.index_name = ai.index_name AND aip.status = 'UNUSABLE')
	OR EXISTS (SELECT 1 FROM all_ind_subpartitions ais WHERE ais.index_owner = ai.owner AND ais.index_name = ai.index_name AND ais.status = 'UNUSABLE'))")as$S){if($I[$S])$I[$S]["invalid_index"]="1";}return$I;}function
is_view(array$T){return$T["Engine"]=="view";}function
fk_support(array$T){return
true;}function
fields($S){$I=[];$wf=null;$ek=[];foreach(table_constraints($S)as$Xb){if($Xb["type"]=="P")$ek=$Xb["columns"];}foreach(get_rows("SELECT * FROM all_tab_columns WHERE table_name = ".q($S)." AND ".where_owner()." ORDER BY column_id")as$J){$V=$J["DATA_TYPE"];$y=($J["DATA_PRECISION"]==""&&$J["DATA_SCALE"]!=""?"*":$J["DATA_PRECISION"]).",$J[DATA_SCALE]";if($y==","){$y=($V=="RAW"?$J["DATA_LENGTH"]:(preg_match('~CHAR~',$V)?$J["CHAR_COL_DECL_LENGTH"]:""));if($J["CHAR_USED"]=="C"&&preg_match('~^(VARCHAR2|CHAR)$~',$V))$y="$J[CHAR_LENGTH] CHAR";}elseif(strpos($V,"("))$y="";$l=$J["DATA_DEFAULT"];$Cc=false;if($l!==null){$l=rtrim($l);if(preg_match("~^'(?:[^']|'')*'\$~s",$l))$l=idf_unescape($l);elseif(preg_match('~^NULL$~i',$l))$l=null;else$Cc=!is_numeric($l);}if($J["IDENTITY_COLUMN"]=="YES"){if($wf===null)$wf=get_key_vals("SELECT column_name, generation_type FROM all_tab_identity_cols WHERE table_name = ".q($S)." AND ".where_owner());$l="GENERATED ".$wf[$J["COLUMN_NAME"]].($J["DEFAULT_ON_NULL"]=="YES"?" ON NULL":"")." AS IDENTITY";}$jk=["insert"=>1,"select"=>1,"update"=>1,"order"=>1];if($J["DATA_TYPE_OWNER"]==""||$V=="XMLTYPE")$jk["where"]=1;$I[$J["COLUMN_NAME"]]=["field"=>$J["COLUMN_NAME"],"full_type"=>$V.($y?"($y)":""),"type"=>strtolower($V),"length"=>$y,"default"=>$l,"default_sql"=>($Cc&&$J["IDENTITY_COLUMN"]!="YES"),"null"=>($J["NULLABLE"]=="Y"),"auto_increment"=>($J["IDENTITY_COLUMN"]=="YES"),"privileges"=>$jk,"primary"=>in_array($J["COLUMN_NAME"],$ek),];}return$I;}function
table_constraints($S,$h=null){static$gb=[];if(!$h&&isset($gb[$S]))return$gb[$S];$I=[];foreach(get_rows('SELECT c.constraint_name "name", c.constraint_type "type", c.r_owner "r_owner", c.r_constraint_name "r_constraint", c.delete_rule "delete_rule", cc.column_name "column"
FROM all_constraints c
JOIN all_cons_columns cc ON cc.owner = c.owner AND cc.constraint_name = c.constraint_name
WHERE c.constraint_type IN (\'P\', \'U\', \'R\') AND '.where_owner("c.owner")." AND c.table_name = ".q($S).'
ORDER BY cc.position',$h)as$J){$B=$J["name"];$I[$B]["type"]=$J["type"];$I[$B]["r_owner"]=$J["r_owner"];$I[$B]["r_constraint"]=$J["r_constraint"];$I[$B]["delete_rule"]=$J["delete_rule"];$I[$B]["columns"][]=$J["column"];}if(!$h)$gb[$S]=$I;return$I;}function
indexes($S,$h=null){$I=[];$Yb=[];$zj=[];foreach(table_constraints($S,$h)as$B=>$Xb)$Yb[$B]=$Xb["type"];foreach(get_rows("SELECT aic.*, atc.data_default, ai.status, ai.partitioned
FROM all_ind_columns aic
JOIN all_indexes ai ON ai.owner = aic.index_owner AND ai.index_name = aic.index_name
LEFT JOIN all_tab_cols atc ON aic.column_name = atc.column_name AND aic.table_name = atc.table_name AND aic.index_owner = atc.owner
WHERE aic.table_name = ".q($S)." AND ".where_owner("aic.table_owner")."
ORDER BY aic.column_position",$h)as$J){$If=$J["INDEX_NAME"];$Kb=$J["DATA_DEFAULT"];$Kb=($Kb?trim($Kb,'"'):$J["COLUMN_NAME"]);$V=idx($Yb,$If);$I[$If]["type"]=($V=="P"?"PRIMARY":($V=="U"?"UNIQUE":"INDEX"));$I[$If]["invalid"]=($J["STATUS"]=="UNUSABLE");$I[$If]["columns"][]=$Kb;$I[$If]["lengths"][]=($J["CHAR_LENGTH"]&&$J["CHAR_LENGTH"]!=$J["COLUMN_LENGTH"]?$J["CHAR_LENGTH"]:null);$I[$If]["descs"][]=($J["DESCEND"]&&$J["DESCEND"]=="DESC"?'1':null);if($J["PARTITIONED"]=="YES")$zj[$If]=q($If);}if($zj){$Bf=where_owner("index_owner")." AND index_name IN (".implode(", ",$zj).") AND status = 'UNUSABLE'";foreach(get_rows("SELECT index_name FROM all_ind_partitions WHERE $Bf UNION SELECT index_name FROM all_ind_subpartitions WHERE $Bf",$h)as$J)$I[$J["INDEX_NAME"]]["invalid"]=true;}uasort($I,function($ha,$Pa){$C=["PRIMARY"=>0,"UNIQUE"=>1,"INDEX"=>2];return$C[$ha["type"]]-$C[$Pa["type"]];});return$I;}function
view($B){$K=get_rows('SELECT text "select" FROM '.views_table("view_name, text").' WHERE view_name = '.q($B));return($K?$K[0]:[]);}function
collations(){return[];}function
information_schema($k,$L=""){return
in_array($L!=""?$L:$k,["INFORMATION_SCHEMA","SYS","SYSTEM"]);}function
error(){return
h(connection()->error);}function
explain(Db$g,$G){$g->query("EXPLAIN PLAN FOR $G");return$g->query("SELECT * FROM plan_table");}function
found_rows(array$T,array$Z){}function
auto_increment(){return"";}function
alter_table($S,$B,array$o,array$te,$f,$wd,$Gb,$La,$_j){$b=$dd=[];$cj=($S?fields($S):[]);foreach($o
as$n){$X=$n[1];if($X&&$n[0]!=""&&idf_escape($n[0])!=$X[0])queries("ALTER TABLE ".table($S)." RENAME COLUMN ".idf_escape($n[0])." TO $X[0]");$bj=$cj[$n[0]];if($X&&$bj){$zi=process_field($bj,$bj);if(array_slice($X,1)==array_slice($zi,1))continue;if($X[2]==$zi[2])$X[2]="";}if($X){list($X[2],$X[3])=[$X[3],$X[2]];$b[]=($S!=""?($n[0]!=""?"MODIFY (":"ADD ("):"  ").implode($X).($S!=""?")":"");}else$dd[]=idf_escape($n[0]);}$b=array_merge($b,$te);if($S=="")return
queries("CREATE TABLE ".table($B)." (\n".implode(",\n",$b)."\n)");return(!$b||queries("ALTER TABLE ".table($S)."\n".implode("\n",$b)))&&(!$dd||queries("ALTER TABLE ".table($S)." DROP (".implode(", ",$dd).")"))&&($S==$B||queries("ALTER TABLE ".table($S)." RENAME TO ".table($B)));}function
alter_indexes($S,$b){$dd=[];$rk=[];foreach($b
as$X){if($X[0]!="INDEX"){$X[2]=preg_replace('~ DESC$~','',$X[2]);$i=($X[2]=="DROP"?"\nDROP CONSTRAINT ".idf_escape($X[1]):"\nADD".($X[1]!=""?" CONSTRAINT ".idf_escape($X[1]):"")." $X[0] ".($X[0]=="PRIMARY"?"KEY ":"")."(".implode(", ",$X[2]).")");array_unshift($rk,"ALTER TABLE ".table($S).$i);}elseif($X[2]=="DROP")$dd[]=idf_escape($X[1]);else$rk[]="CREATE INDEX ".idf_escape($X[1]!=""?$X[1]:uniqid($S."_"))." ON ".table($S)." (".implode(", ",$X[2]).")";}if($dd)array_unshift($rk,"DROP INDEX ".implode(", ",$dd));foreach($rk
as$G){if(!queries($G))return
false;}return
true;}function
foreign_keys($S){$I=[];$fn=[];foreach(table_constraints($S)as$B=>$Xb){if($Xb["type"]=="R"){$I[$B]=["source"=>$Xb["columns"],"target"=>[],"on_delete"=>$Xb["delete_rule"],"on_update"=>null,];$fn[$B]=[$Xb["r_owner"],$Xb["r_constraint"]];}}if($fn){$Z=[];foreach($fn
as$cn)$Z[]="(owner = ".q($cn[0])." AND constraint_name = ".q($cn[1]).")";foreach(get_rows("SELECT owner, constraint_name, table_name, column_name FROM all_cons_columns WHERE ".implode(" OR ",array_unique($Z))." ORDER BY position")as$J){foreach($fn
as$B=>$cn){if($cn==[$J["OWNER"],$J["CONSTRAINT_NAME"]]){$I[$B]["db"]=($J["OWNER"]==DB?"":$J["OWNER"]);$I[$B]["table"]=$J["TABLE_NAME"];$I[$B]["target"][]=$J["COLUMN_NAME"];}}}}return$I;}function
trigger($B,$S){if($B=="")return[];$K=get_rows('SELECT trigger_name "Trigger", trigger_type "Type", triggering_event "Event", trigger_body "Statement"
FROM all_triggers
WHERE trigger_name = '.q($B)." AND ".where_owner());$I=reset($K);if($I){$V=$I["Type"];$I["Timing"]=(preg_match('~^(BEFORE|AFTER|INSTEAD OF)~',$V,$A)?$A[1]:$V);$I["Type"]=(preg_match('~EACH ROW~',$V)||$V=="INSTEAD OF"?"FOR EACH ROW":"");}return($I?:[]);}function
triggers($S){$I=[];foreach(get_rows("SELECT trigger_name, trigger_type, triggering_event FROM all_triggers WHERE table_name = ".q($S)." AND ".where_owner())as$J)$I[$J["TRIGGER_NAME"]]=[preg_replace('~ (STATEMENT|EACH ROW)$~','',$J["TRIGGER_TYPE"]),$J["TRIGGERING_EVENT"]];return$I;}function
trigger_options(){return["Timing"=>["BEFORE","AFTER","INSTEAD OF"],"Event"=>["INSERT","UPDATE","DELETE","INSERT OR UPDATE","INSERT OR DELETE","UPDATE OR DELETE","INSERT OR UPDATE OR DELETE"],"Type"=>["FOR EACH ROW",""],];}function
truncate_tables(array$U){return
apply_queries("TRUNCATE TABLE",$U);}function
drop_views(array$Co){return
apply_queries("DROP VIEW",$Co);}function
drop_tables(array$U){return
apply_queries("DROP TABLE",$U);}function
last_id($H){return"0";}function
create_database($k,$Gb){$I=queries("CREATE USER ".idf_escape($k)." NO AUTHENTICATION");return($I?queries("GRANT UNLIMITED TABLESPACE TO ".idf_escape($k)):$I);}function
drop_databases(array$j){$I=true;foreach($j
as$k)$I=!!queries("DROP USER ".idf_escape($k)." CASCADE")&&$I;return$I;}function
rename_database($B,$Gb){return!!queries("ALTER USER ".idf_escape(DB)." RENAME TO ".idf_escape($B));}function
show_variables(){return
get_rows('SELECT name, display_value FROM v$parameter');}function
show_status(){$I=[];$K=get_rows('SELECT * FROM v$instance');foreach(reset($K)as$x=>$X)$I[]=[$x,$X];return$I;}function
process_list(){return
get_rows('SELECT
	sess.process AS "process",
	sess.username AS "user",
	sess.schemaname AS "schema",
	sess.status AS "status",
	sess.wait_class AS "wait_class",
	sess.seconds_in_wait AS "seconds_in_wait",
	sql.sql_text AS "sql_text",
	sess.machine AS "machine",
	sess.port AS "port"
FROM v$session sess
LEFT JOIN v$sql sql ON sql.sql_id = sess.sql_id
WHERE sess.type = \'USER\'
ORDER BY PROCESS
');}function
convert_field(array$n){if($n["type"]=="sdo_geometry")return"SDO_UTIL.TO_WKTGEOMETRY(".idf_escape($n["field"]).")";}function
unconvert_field(array$n,$I){return($n["type"]=="sdo_geometry"?"SDO_UTIL.FROM_WKTGEOMETRY($I)":$I);}function
support($Yd){return
preg_match('~^(columns|database|drop_col|fast_status|indexes|descidx|processlist|sql|status|table|trigger|variables|view|view_trigger)$~',$Yd);}}class
Adminer{static$instance;var$error='';function
name(){return"<a href='https://www.adminer.org/'".target_blank()." id='h1'><img src='".h(preg_replace("~\\?.*~","",ME)."?file=logo.svg&version=6.3.4+9b21a14c")."' width='24' height='24' alt='' id='logo'>Adminer</a>";}function
credentials(){return[SERVER,$_GET["username"],get_password()];}function
connectSsl(){}function
permanentLogin($i=false){return
password_file($i);}function
bruteForceKey(){return$_SERVER["REMOTE_ADDR"];}function
verifyLoginToken(){return
true;}function
serverName($N){return
h($N);}function
database(){return
DB;}function
databases($re=true){return
get_databases($re);}function
pluginsLinks(){}function
operators($Km=null){return
driver()->operators($Km);}function
schemas(){$I=schemas();if($_GET["ns"]!=""&&!in_array($_GET["ns"],$I))array_unshift($I,$_GET["ns"]);return$I;}function
queryTimeout(){return
2;}function
afterConnect(){}function
headers(){}function
csp(array$mc){return$mc;}function
verifyVersion(){return
true;}function
donation(){return"<a href='https://www.adminer.org/donation/'".target_blank()." id='donation' title='".'Donate'."'>❤️</a>";}function
serviceWorker(){service_worker();}function
manifest(){$qf=$_SERVER["HTTP_HOST"]?:$_SERVER["SERVER_NAME"];$Bl=preg_replace('~\?.*~','',ME)?:'.';return['name'=>"Adminer".($qf!=""?" - $qf":""),'short_name'=>'Adminer','description'=>'Database management in a single PHP file','start_url'=>$Bl,'scope'=>$Bl,'display'=>'minimal-ui','icons'=>[['src'=>preg_replace("~\\?.*~","",ME)."?file=logo.svg&version=6.3.4+9b21a14c",'sizes'=>'any','type'=>'image/svg+xml']],];}function
head($rc=null){return
true;}function
bodyClass(){echo" adminer";}function
css(){$I=[];foreach(["","-dark"]as$Eh){$p="adminer$Eh.css";if(file_exists($p)){$fe=file_get_contents($p);$I["$p?v=".crc32($fe)]=($Eh?"dark":(preg_match('~prefers-color-scheme:\s*dark~',$fe)?'':'light'));}}return$I;}function
loginForm(){echo"<table class='layout'>\n",adminer()->loginFormField('driver','<tr><th id="label-driver">'.'System'.'<td>',html_select("auth[driver]",SqlDriver::$drivers,DRIVER,on('change','loginDriver'),'label-driver')),adminer()->loginFormField('server','<tr><th id="label-server">'.'Server'.'<td>',"<input name='auth[server]' aria-labelledby='label-server' value='".h(SERVER)."' title='".'hostname[:port] or :socket'."' placeholder='localhost' autocapitalize='off'>"),adminer()->loginFormField('username','<tr><th id="label-username">'.'Username'.'<td>','<input name="auth[username]" id="username" aria-labelledby="label-username" autofocus value="'.h($_GET["username"]).'" autocomplete="username" autocapitalize="off">'.script("fire(qs('#username').form['auth[driver]'], 'change');")),adminer()->loginFormField('password','<tr><th id="label-password">'.'Password'.'<td>','<input type="password" name="auth[password]" aria-labelledby="label-password" autocomplete="current-password">'),adminer()->loginFormField('db','<tr><th id="label-db">'.'Database'.'<td>','<input name="auth[db]" aria-labelledby="label-db" value="'.h($_GET["db"]).'" autocapitalize="off">'),"</table>\n","<p><input type='submit' value='".'Login'."'>\n",checkbox("auth[permanent]",1,$_COOKIE["adminer_permanent"],'Permanent login')."\n";}function
loginFormField($B,$hf,$Y){return$hf.$Y."\n";}function
login($Vg,#[\SensitiveParameter]
$E){if($E=="")return'Adminer does not support accessing a database without a password.'.require_password_link(null);if(!Driver::$passwords)return'The database does not support passwords.'.require_password_link($E);if(!password_required())return'The server accepts any password, so filling it in protects nothing.'.require_password_link($E);return
true;}function
tableName(array$Km){return
h($Km["Name"]);}function
fieldName(array$n,$C=0){$V=$n["full_type"].($n["null"]?" NULL":"");$f=$n["comment"];return'<span title="'.h($V.($f!=""?($V?": ":"").$f:'')).'">'.h($n["field"]).'</span>';}function
commentValue($V,$f){if($f==""||$V=='SCHEMA'||$V=='TABLE'||$V=='COLUMN')return
h($f);$Xj=function($kl,$kb='td'){return
preg_replace('~^~m','<tr>',preg_replace('~\|~',"<$kb>",preg_replace('~\|$~m',"",rtrim($kl))));};$S='(\+--[-+]+\+\n)';$J='(\| .* \|\n)';return"<pre>\n".preg_replace_callback("~^$S?$J$S?($J*)$S?~m",function($A)use($Xj){return"<table>\n".($A[1]?"<thead>".$Xj($A[2],'th')."<tbody>\n":$Xj($A[2])).$Xj($A[4])."\n</table>";},preg_replace('~(\n(    -|mysql)&gt; )(.+)~',"\\1<code class='jush-sql'>\\3</code>",preg_replace('~(.+)\n---+\n~',"<b>\\1</b>\n",h($f))))."</pre>\n";}function
commentInput($V,$c,$f){$Y=h($f);return(preg_match('~\n~',$Y)?"<textarea$c rows='2' cols='".($V=='TABLE'?20:30)."' style='vertical-align: bottom;'>\n$Y</textarea>":"<input$c value='$Y'>");}function
selectLinks(array$Km,$O=""){$B=$Km["Name"];echo'<p class="links">';$Qg=[];if($B!="")$Qg["select"]='Select data';if(support("table")||support("indexes"))$Qg["table"]='Show structure';if(support("table")){if(is_view($Km)){if(support("view"))$Qg["view"]='Alter view';}elseif(function_exists('Adminer\alter_table')&&$B!="")$Qg["create"]='Alter table';}if($O!==null)$Qg["edit"]='New item';foreach($Qg
as$x=>$X)echo" <a href='".h(ME)."$x=".url_escape($B).($x=="edit"?$O:"")."'".bold(isset($_GET[$x])).">$X</a>";echo"\n";}function
foreignKeys($S){return
foreign_keys($S);}function
backwardKeys($S,$Jm){return[];}function
backwardKeysPrint(array$Ra,array$J){}function
selectQuery($G,$P,$Wd=false){$I="\n";if(!$Wd&&($Go=driver()->warnings())){$t="warnings";$I=", <a href='#$t' class='toggle'>".'Warnings'."</a>"."$I<div id='$t' class='hidden'>\n$Go</div>\n";}return"<p><code class='sql jush-".JUSH."'>".h(str_replace("\n"," ",$G))."</code> <span class='time'>(".format_time($P).")</span>".(support("sql")?" <a href='".h(ME)."sql=".url_escape($G)."' class='hover'>".'Edit'."</a>":"").$I;}function
sqlCommandQuery($G){return
shorten_utf8(trim($G),1000);}function
sqlPrintAfter(){}function
sqlUrlLength(){return
2000;}function
explain(Db$g,$G,array$Yi){$H=explain($g,$G);if(!$H)return"";ob_start();print_select_result($H,$g,$Yi);return
ob_get_clean();}function
rowDescription($S){return"";}function
rowDescriptions(array$K,array$ue){return$K;}function
selectLink($X,array$n){}function
selectVal($X,$_,array$n,$fj){$I=($X===null?"<i>NULL</i>":(preg_match("~char|binary|boolean~",$n["type"])&&!preg_match("~var~",$n["type"])?"<code>$X</code>":(preg_match('~^jsonb?$~',$n["full_type"])?"<code class='jush-json'>$X</code>":$X)));if(is_blob($n)&&!is_utf8($X))$I="<i>".lang_format(['%d byte','%d bytes'],strlen($fj))."</i>";return($_?"<a href='".h($_)."'".(is_url($_)?target_blank():"").">$I</a>":$I);}function
editVal($X,array$n){return$X;}function
config(){return[];}function
tableStructurePrint(array$o,$Km=null){echo"<div class='scrollable'>\n","<table class='nowrap odds'>\n","<thead><tr><th>".'Column'."<th>".'Type'.(support("comment")?"<th>".'Comment':"")."<tbody>\n";$qo=(support("type")?types():[]);foreach($o
as$n){echo"<tr><th>".h($n["field"]).doc_link([JUSH=>$n["doc"]]);$V=h($n["full_type"]);$Gb=h($n["collation"]);echo"<td><span title='$Gb'>".(in_array($V,$qo)?"<a href='".h(ME.'type='.url_escape($V))."'>$V</a>":$V.($Gb&&isset($Km["Collation"])&&$Gb!=$Km["Collation"]?" $Gb":""))."</span>",($n["null"]?" <i>NULL</i>":""),($n["auto_increment"]?" <i>".'Auto Increment'."</i>":""),(isset($n["default"])?" <span title='".'Default value'."'>[<b>".($n["generated"]||$n["default_sql"]?"<code class='sql jush-".JUSH."'>".shorten_utf8(preg_replace('~\s+~',' ',ltrim($n["default"])),80,"</code>"):h($n["default"]))."</b>]</span>":""),(support("comment")?"<td>".adminer()->commentValue('COLUMN',$n["comment"]):""),"\n";}echo"</table>\n","</div>\n";}function
tableIndexesPrint(array$w,array$Km){$uj=false;foreach($w
as$B=>$v)$uj|=!!$v["partial"];echo"<table>\n";$Ac=first(driver()->indexAlgorithms($Km));foreach($w
as$B=>$v){ksort($v["columns"]);$gk=[];foreach($v["columns"]as$x=>$X)$gk[]="<i>".h($X)."</i>".($v["lengths"][$x]?"(".h($v["lengths"][$x]).")":"").($v["descs"][$x]?" DESC":"");echo"<tr title='".h($B)."'>","<th>".h($v["type"]).($Ac&&$v['algorithm']!=$Ac?" (".h($v['algorithm']).")":""),"<td>".implode(", ",$gk).($v["invalid"]?" <span class='error'>INVALID</span>":"");if($uj)echo"<td>".($v['partial']?"<code class='sql jush-".JUSH."'>WHERE ".h($v['partial']):"");echo"\n";}echo"</table>\n";}function
namePattern($V){if($V=="FOREIGN"||$V=="CHECK")return"";if($V=="TRIGGER")return"{table}_{timing}{event}";return(JUSH=="sql"?"":"{table}_")."{columns}";}function
selectColumnInput($c,array$e,$Y="",$Mj=""){return
select_input($c,$e,$Y,$Mj);}function
selectColumnsPrint(array$M,array$e){print_fieldset("select",'Select',$M);$s=0;$M[""]=[];foreach($M
as$x=>$X){$X=idx($_GET["columns"],$x,[]);$d=adminer()->selectColumnInput(" name='columns[$s][col]' aria-labelledby='legend-select' data-default=''".on('change',($x!==""?'selectFieldChange':'selectAddRow')),$e,$X["col"]);echo"<div>".(driver()->functions||driver()->grouping?html_select("columns[$s][fun]",[-1=>""]+array_filter(['Functions'=>driver()->functions,'Aggregation'=>driver()->grouping]),$X["fun"]," data-default=''".on('change',($x!==""?'helpClose':'selectFunAddRow')).on_help_value(' (.*)|$','($1)'),'legend-select')."($d)":$d)."</div>\n";$s++;}echo"</div></fieldset>\n";}function
selectSearchPrint(array$Z,array$e,array$w,$Km=null){print_fieldset("search",'Search',$Z);foreach($w
as$s=>$v){if($v["type"]=="FULLTEXT")echo"<div>(<i>".implode("</i>, <i>",array_map('Adminer\h',$v["columns"]))."</i>) ".h(driver()->fulltextOperator)," <input type='search' name='fulltext[".h($s)."]' aria-labelledby='legend-search'"." value='".h(idx($_GET["fulltext"],$s))."' data-default=''".on('input','selectFieldChange').">",(JUSH=='sql'?checkbox("boolean[$s]",1,isset($_GET["boolean"][$s]),"BOOL"):''),"</div>\n";}$Ni=adminer()->operators($Km);foreach(array_merge((array)$_GET["where"],[[]])as$s=>$X){$s=number($s);if(!$X||(("$X[col]$X[val]"!=""||preg_match('~NULL$~',$X["op"]))&&in_array($X["op"],$Ni)))echo"<div>".adminer()->selectColumnInput(" name='where[$s][col]' aria-labelledby='legend-search' data-default=''".on('change',($X?'selectFieldChange':'selectAddRow')),$e,$X["col"],"(".'anywhere'.")"),html_select("where[$s][op]",$Ni,$X["op"]," data-default='".h(first($Ni))."'".on('change','selectFirstChange'),'legend-search'),"<input type='search' name='where[$s][val]' aria-labelledby='legend-search' value='".h($X["val"])."' data-default=''".on('input','selectFirstChange').on('keydown','selectSearchKeydown').on('search','selectSearchSearch').">","</div>\n";}echo"</div></fieldset>\n";}function
selectOrderPrint(array$C,array$e,array$w){print_fieldset("sort",'Sort',$C);$s=0;foreach((array)$_GET["order"]as$x=>$X){if($X!=""){echo"<div>".adminer()->selectColumnInput(" name='order[$s]' aria-labelledby='legend-sort' data-default=''".on('change','selectFieldChange'),$e,$X),checkbox("desc[$s]",1,isset($_GET["desc"][$x]),'descending')."</div>\n";$s++;}}echo"<div>".adminer()->selectColumnInput(" name='order[$s]' aria-labelledby='legend-sort' data-default=''".on('change','selectAddRow'),$e),checkbox("desc[$s]",1,false,'descending')."</div>\n","</div></fieldset>\n";}function
selectLimitPrint($z){echo"<fieldset><legend id='legend-limit'>".'Limit'."</legend><div>","<input type='number' name='limit' class='size' aria-labelledby='legend-limit' value='".h($z?:"")."' data-default='50'".on('input','selectFieldChange').">","</div></fieldset>\n";}function
selectLengthPrint($kn){echo"<fieldset><legend id='legend-length'>".'Text length'."</legend><div>","<input type='number' name='text_length' class='size' aria-labelledby='legend-length' value='".h($kn)."' data-default='100'>","</div></fieldset>\n";}function
selectActionPrint(array$w){echo"<fieldset><legend>".'Action'."</legend><div>","<input type='submit' value='".'Select'."'>"," <span id='noindex' title='".'Full table scan'."'></span>","<script".nonce().">\n","const indexColumns = ";$e=[];foreach($w
as$v){$qc=reset($v["columns"]);if($v["type"]!="FULLTEXT"&&$qc)$e[$qc]=1;}$e[""]=1;foreach($e
as$x=>$X)json_row($x);echo";\n","selectFieldChange.call(qs('#form')['select']);\n","</script>\n","</div></fieldset>\n";}function
selectCommandPrint(){return!information_schema(DB);}function
selectImportPrint(){return!information_schema(DB);}function
selectEmailPrint(array$rd,array$e){}function
selectColumnsProcess(array$e,array$w){$M=[];$Ne=[];foreach((array)$_GET["columns"]as$x=>$X){if($X["fun"]=="count"||($X["col"]!=""&&(!$X["fun"]||in_array($X["fun"],driver()->functions)||in_array($X["fun"],driver()->grouping)))){$M[$x]=apply_sql_function($X["fun"],($X["col"]!=""?idf_escape($X["col"]):"*"));if(!in_array($X["fun"],driver()->grouping))$Ne[]=$M[$x];}}return[$M,$Ne];}function
selectSearchProcess(array$o,array$w,$Km=null){$I=[];foreach($w
as$s=>$v){if($v["type"]=="FULLTEXT"&&idx($_GET["fulltext"],$s)!="")$I[]=driver()->fulltextSql($s,$v,$_GET["fulltext"][$s],isset($_GET["boolean"][$s]));}$Ni=adminer()->operators($Km);foreach((array)$_GET["where"]as$x=>$X){$X+=["col"=>"","op"=>first($Ni),"val"=>""];$_GET["where"][$x]=$X;$Eb=$X["col"];if(("$Eb$X[val]"!=""||preg_match('~NULL$~',$X["op"]))&&in_array($X["op"],$Ni)){if($X["op"]=="SQL"&&(!$_POST||!verify_token()))SqlDb::$untrusted=true;$Rb=[];foreach(($Eb!=""?[$Eb=>idx($o,$Eb,[])]:$o)as$B=>$n){if($Eb!=""||is_searchable($n,$X))$Rb[]=adminer()->selectSearchCondition(driver()->convertSearch(idf_escape($B),$X,$n),$X["op"],$X["val"]);}$I[]=(count($Rb)==1?$Rb[0]:($Rb?"(".implode(" OR ",$Rb).")":"1 = 0"));}}return$I;}function
selectSearchCondition($d,$Ji,$X){if(preg_match('~IN$~',$Ji))return"$d $Ji ".($X!=""?process_in($X):"(NULL)");if($Ji=="BETWEEN")return"$d $Ji ".process_between($X);if($Ji=="SQL")return"$d $X";if(preg_match('~^(I?LIKE) %%$~',$Ji,$A))return"$d $A[1] ".q("%$X%");if($Ji=="FIND_IN_SET")return"$Ji(".q($X).", $d)";return"$d $Ji".(!preg_match('~NULL$~',$Ji)?" ".q($X):"");}function
selectOrderProcess(array$o,array$w){$I=[];foreach((array)$_GET["order"]as$x=>$X){if($X!=""){$r=preg_match('~^((COUNT\(DISTINCT |([A-Z0-9_]+)\()(`(?:[^`\\\\]|``)+`|"(?:[^"\\\\]|"")+")\)|COUNT\(\*\))$~',$X,$A)&&($A[3]==""||in_array(strtolower($A[3]),array_merge(driver()->functions,driver()->grouping)));$I[]=($r?$X:idf_escape($X)).(isset($_GET["desc"][$x])?" DESC".(JUSH=='pgsql'&&(!isset($o[$X])||$o[$X]["null"])?" NULLS LAST":""):"");}}return$I;}function
selectLimitProcess(){return(isset($_GET["limit"])?intval($_GET["limit"]):50);}function
selectLengthProcess(){return(isset($_GET["text_length"])?"$_GET[text_length]":"100");}function
selectEmailProcess(array$Z,array$ue){return
false;}function
selectQueryBuild(array$M,array$Z,array$Ne,array$C,$z,$D){return"";}function
executeQuery($G,$ib){return$ib();}function
messageQuery($G,$mn,$Wd=false){restart_session();$nf=&get_session("queries");if(!idx($nf,$_GET["db"]))$nf[$_GET["db"]]=[];if(strlen($G)>1e6)$G=preg_replace('~[\x80-\xFF]+$~','',substr($G,0,1e6))."\n…";$nf[$_GET["db"]][]=[$G,time(),$mn];$mm="sql-".count($nf[$_GET["db"]]);$I="<a href='#$mm' class='toggle'>".'SQL command'."</a> ".copy_icon()."\n";if(!$Wd&&($Go=driver()->warnings())){$t="warnings-".count($nf[$_GET["db"]]);$I="<a href='#$t' class='toggle'>".'Warnings'."</a>, $I<div id='$t' class='hidden'>\n$Go</div>\n";}return" <span class='time'>".@date("H:i:s")."</span>"." $I<div id='$mm' class='hidden'><pre><code class='jush-".JUSH."'".(utf8_length($G)>1e4?" data-full='".h($G)."'":"").">".shorten_utf8($G,1e4)."</code></pre>".($mn?" <span class='time'>($mn)</span>":'').(support("sql")?'<p><a href="'.h(str_replace("db=".url_escape(DB),"db=".url_escape($_GET["db"]),ME).'sql=&history='.(count($nf[$_GET["db"]])-1)).'">'.'Edit'.'</a>':'').'</div>';}function
error(){return
error();}function
editRowPrint($S,array$o,$J,$co,$G='',$mn=''){echo($G!=""?"<p><code class='sql jush-".JUSH."'>".h(str_replace("\n"," ",$G))."</code> <span class='time'>($mn)</span>\n":"");}function
editFunctions(array$n){$I=($n["null"]?"NULL/":"");$df=isset($_GET["select"])||where($_GET);foreach([driver()->insertFunctions,driver()->editFunctions]as$x=>$He){if(!$x||(!isset($_GET["call"])&&$df)){foreach($He
as$Ij=>$X){if(!$Ij||preg_match("~$Ij~",$n["type"]))$I
.="/$X";}}if($x&&$He&&!preg_match('~set|bool~',$n["type"])&&!is_blob($n))$I
.="/SQL";}if($n["auto_increment"]&&!$df)$I='Auto Increment';return
explode("/",$I);}function
editInput($S,array$n,$c,$Y){if($n["type"]=="enum")return(isset($_GET["select"])?"<label><input type='radio'$c value='orig' checked><i>".'original'."</i></label> ":"").enum_input("radio",$c,$n,$Y,"NULL");return"";}function
editHint($S,array$n,$Y){return"";}function
processInput(array$n,$Y,$r=""){if($r=="SQL")return$Y;$B=$n["field"];$I=q($Y);if(preg_match('~^(now|getdate|uuid)$~',$r))$I="$r()";elseif(preg_match('~^current_(date|timestamp)$~',$r))$I=$r;elseif(preg_match('~^([+-]|\|\|)$~',$r))$I=idf_escape($B)." $r $I";elseif(preg_match('~^[+-] interval$~',$r))$I=idf_escape($B)." $r ".(preg_match("~^(\\d+|'[0-9.: -]') [A-Z_]+\$~i",$Y)&&JUSH!="pgsql"?$Y:$I);elseif(preg_match('~^(addtime|subtime|concat)$~',$r))$I="$r(".idf_escape($B).", $I)";elseif(preg_match('~^(md5|sha1|password|encrypt)$~',$r))$I="$r($I)";return
unconvert_field($n,$I);}function
dumpOutput(){$I=['text'=>'open','file'=>'save'];if(function_exists('gzencode'))$I['gz']='gzip';return$I;}function
dumpFormat(){return(support("dump")?['sql'=>'SQL']:[])+['csv'=>'CSV,','csv;'=>'CSV;','tsv'=>'TSV'];}function
dumpPrint(){}function
dumpDatabase($k){}function
dumpTable($S,$Am,$ig=0){if($_POST["format"]!="sql"){echo"\xef\xbb\xbf";if($Am)dump_csv(array_keys(fields($S)));}else{if($ig==2){$o=[];foreach(fields($S)as$B=>$n)$o[]=idf_escape($B)." ".full_type_sql($n);$i="CREATE TABLE ".table($S)." (".implode(", ",$o).")";}else$i=create_sql($S,$_POST["auto_increment"],$Am);set_utf8mb4($i);if($Am&&$i){if(($Am=="DROP+CREATE"&&!function_exists('Adminer\drop_sql'))||$ig==1)echo"DROP ".($ig==2?"VIEW":"TABLE")." IF EXISTS ".table($S).";\n";if($ig==1)$i=remove_definer($i);echo"$i;\n\n";}}}function
dumpData($S,$Am,$G,array$M=[],array$Z=[],array$Ne=[],array$C=[]){if($Am){$gh=(JUSH=="sqlite"?0:1048576);$o=[];$xf=false;if($_POST["format"]=="sql"){if($Am=="TRUNCATE+INSERT"&&!function_exists('Adminer\truncate_all_sql'))echo
truncate_sql($S).";\n";$o=fields($S);if(JUSH=="mssql"){foreach($o
as$n){if($n["auto_increment"]){echo"SET IDENTITY_INSERT ".table($S)." ON;\n";$xf=true;break;}}}}$H=($G!=""?connection()->query($G,1):driver()->select($S,($M?:["*"]),$Z,$Ne,$C,0));if($H){$Tf="";$cb="";$rg=[];$Ie=[];$kj="";$Cm="";$ae=($S!=''?'fetch_assoc':'fetch_row');$ic=0;while($J=$H->$ae()){if(!$rg){$yo=[];foreach($J
as$X){$n=$H->fetch_field();if(idx($o[$n->name],'generated')||(JUSH=="mssql"&&isset($o[$n->name])&&!isset($o[$n->name]["privileges"]["insert"]))){$Ie[$n->name]=true;continue;}$rg[]=$n->name;if(JUSH=="pgsql"&&isset($o[$n->name])&&is_identity_always($o[$n->name]))$kj=" OVERRIDING SYSTEM VALUE";$x=idf_escape($n->name);$yo[]="$x = VALUES($x)";}$Cm=($Am=="INSERT+UPDATE"?"\nON DUPLICATE KEY UPDATE ".implode(", ",$yo):"").";\n";}foreach($J
as$x=>$X){if(is_array($X))$J[$x]=json_encode($X,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);}if($_POST["format"]!="sql"){if($Am=="table"){dump_csv($rg);$Am="INSERT";}dump_csv($J);}else{if(!$Tf)$Tf="INSERT INTO ".table($S)." (".implode(", ",array_map('Adminer\idf_escape',$rg)).")$kj VALUES";foreach($J
as$x=>$X){if($Ie[$x]){unset($J[$x]);continue;}$n=$o[$x];$J[$x]=($X===null?"NULL":($X===false?0:unconvert_field($n,preg_match(number_type(),$n["type"])&&!preg_match('~\[~',$n["full_type"])&&is_numeric($X)?$X:(!is_blob($n)||is_utf8($X)?q($X):driver()->quoteBinary($X)))));}$kl=($gh?"\n":" ")."(".implode(",\t",$J).")";if(!$cb)$cb=$Tf.$kl;elseif(JUSH=='mssql'?$ic%1000!=0:strlen($cb)+4+strlen($kl)+strlen($Cm)<$gh)$cb
.=",$kl";else{echo$cb.$Cm;$cb=$Tf.$kl;}}$ic++;}if($cb)echo$cb.$Cm;}elseif($_POST["format"]=="sql")echo"-- ".str_replace("\n"," ",connection()->error)."\n";else
dump_csv([connection()->error]);if($xf)echo"SET IDENTITY_INSERT ".table($S)." OFF;\n";}}function
dumpFilename($vf){return
friendly_url($vf!=""?$vf:(SERVER?:"localhost"));}function
dumpHeaders($vf,$Lh=false){$jj=$_POST["output"];$Rd=(preg_match('~sql~',$_POST["format"])?"sql":($Lh?"tar":"csv"));header("Content-Type: ".($jj=="gz"?"application/x-gzip":($Rd=="tar"?"application/x-tar":($Rd=="sql"||$jj!="file"?"text/plain":"text/csv")."; charset=utf-8")));if($jj=="gz"){ob_start(function($R){return
gzencode($R);},1e6);}return$Rd;}function
dumpFooter(){if($_POST["format"]=="sql")echo"-- ".gmdate("Y-m-d H:i:s e")."\n";}function
importServerPath(){return"adminer.sql";}function
importPrint(){}function
importProcess(){return
false;}function
homepage(){echo'<p class="links">'.($_GET["ns"]==""&&support("database")?'<a href="'.h(ME).'database=">'.'Alter database'."</a>\n":""),(support("scheme")?"<a href='".h(ME)."scheme='>".($_GET["ns"]!=""?'Alter schema':'Create schema')."</a>\n":""),($_GET["ns"]!==""?'<a href="'.h(ME).'schema=">'.'Database schema'."</a>\n":""),(support("privileges")?"<a href='".h(ME)."privileges='>".'Privileges'."</a>\n":"");if($_GET["ns"]!=="")echo(support("routine")?"<a href='#routines'>".'Routines'."</a>\n":""),(support("sequence")?"<a href='#sequences'>".'Sequences'."</a>\n":""),(support("type")?"<a href='#user-types'>".'User types'."</a>\n":""),(support("event")?"<a href='#events'>".'Events'."</a>\n":"");return
true;}function
tablesColumns(array$e){return$e;}function
navigation($Dh){echo"<h1>".adminer()->name()." <span class='version'>".VERSION;$gi=$_COOKIE["adminer_version"];$Ao=(version_compare(VERSION,$gi)<0?h($gi):"").version_iframe();echo" <a href='https://www.adminer.org/#download'".target_blank()." id='version'".($Ao?"":" hidden").">$Ao</a>","</span></h1>\n";if($Dh=="auth"){$jj="";foreach((array)$_SESSION["pwds"]as$_o=>$Rl){foreach($Rl
as$N=>$ro){$B=h(get_setting("vendor-$_o-$N")?:get_driver($_o));foreach($ro
as$W=>$E){if($B&&$E!==null){$zc=$_SESSION["db"][$_o][$N][$W];foreach(($zc?array_keys($zc):[""])as$k)$jj
.="<li><a href='".h(auth_url($_o,$N,$W,$k))."'>($B) ".h("$W@").($N!=""?adminer()->serverName($N):"").h($k!=""?" - $k":"")."</a>\n";}}}}if($jj)echo"<ul id='logins'".on('mouseover','menuOver').on('mouseout','menuOut').">\n$jj</ul>\n";}else{$U=[];if($_POST&&!$Dh&&DB!=""){connection()->select_db(DB);if(support("scheme")&&$_GET["ns"]!="")set_schema($_GET["ns"]);}if($_GET["ns"]!==""&&!$Dh&&DB!="")$U=table_status('',true);adminer()->syntaxHighlighting($U);adminer()->databasesPrint($Dh);$ja=[];if(DB==""||!$Dh){if(support("sql")){$ja['sql']="<a href='".h(ME)."sql='".bold(isset($_GET["sql"])&&!isset($_GET["import"])).">".'SQL command'."</a>";$ja['import']="<a href='".h(ME)."import='".bold(isset($_GET["import"])).">".'Import'."</a>";}$ja['dump']="<a href='".h(ME)."dump=".url_escape(isset($_GET["table"])?$_GET["table"]:$_GET["select"])."' id='dump'".bold(isset($_GET["dump"])).">".'Export'."</a>";}$Cf=$_GET["ns"]!==""&&!$Dh&&DB!="";if($Cf&&function_exists('Adminer\alter_table'))$ja['create']='<a href="'.h(ME).'create="'.bold($_GET["create"]==="").">".'Create table'."</a>";$ja=adminer()->menuActions($ja,$Dh);echo($ja?"<p class='links'>\n".implode("\n",$ja)."\n":"");$vl=[];if($Cf){if(function_exists('Adminer\alter_table'))$vl[]=['Create table',ME."create="];if(support("view"))$vl[]=['Create view',ME."view="];$vl[]=['Database schema',ME."schema="];$Zd=['routine'=>['routines','Routines'],'sequence'=>['sequences','Sequences'],'type'=>['user-types','User types'],'event'=>['events','Events'],];foreach($Zd
as$Yd=>$ul){if(support($Yd))$vl[]=[$ul[1],substr(ME,0,-1)."#$ul[0]"];}}if(DB!=""&&!$Dh&&support("extension"))$vl[]=['Extensions',preg_replace('~&ns=[^&]*~','',ME)."ns=#extensions"];$Ql=['privileges'=>'Privileges','processlist'=>'Process list','variables'=>'Variables','status'=>'Status',];foreach($Ql
as$x=>$X){if(support($x))$vl[]=[$X,preg_replace('~&(db|ns)=[^&]*~','',ME)."$x="];}echo($vl?script("jumpSections.unshift(...".json_encode($vl,JSON_UNESCAPED_UNICODE).");"):"");if($Cf){if($U)adminer()->tablesPrint($U);else
echo"<p class='message'>".'No tables.'."</p>\n";}}}function
syntaxHighlighting(array$U){echo
script_src(preg_replace("~\\?.*~","",ME)."?file=jush.js&version=6.3.4+9b21a14c",true);$Gh=preg_replace('~<(?=/script)~i','<\\',Driver::jushModule());echo($Gh?script("addEventListener('DOMContentLoaded', () => {\n$Gh\n});"):"");if(support("sql")){echo"<script".nonce().">\n";if($U){$Qg=[];foreach($U
as$S=>$V)$Qg[]=js_escape_re($S);echo"var jushLinks = { ".JUSH.":";json_row(js_escape(ME).(support("table")?"table":"select").'=$&','/\b(?<!\$)('.implode('|',$Qg).')(?!\$)\b/g',false);$om=["sql","check","event","procedure","trigger","view","type","table","processlist"];if(support("routine")&&array_intersect_key($_GET,array_flip($om))){foreach(routines()as$J)json_row(js_escape(ME).'function='.url_escape($J["SPECIFIC_NAME"]).'&name=$&','/\b'.js_escape_re($J["ROUTINE_NAME"]).'(?=["`\]]?\()/g',false);}json_row('');echo"};\n";foreach(["bac","bra","sqlite_quo","mssql_bra"]as$X)echo"jushLinks.$X = jushLinks.".JUSH.";\n";if(array_intersect_key($_GET,array_flip(["sql","check","event","procedure","trigger","view"]))){$wm=(isset($_GET["trigger"])?['INSERT INTO','UPDATE','DELETE FROM']:(isset($_GET["check"])?[]:(isset($_GET["view"])?['SELECT']:null)));$Na=Driver::jushAutocomplete($U,$wm);echo($Na?"addEventListener('DOMContentLoaded', () => { autocompleter = $Na; });\n":"");}}echo"</script>\n";}echo
script("syntaxHighlighting('".doc_version()."', '".connection()->flavor."');");}function
databasesPrint($Dh){if(support("single_db"))return;$j=adminer()->databases();if(DB&&$j&&!in_array(DB,$j))array_unshift($j,DB);echo"<form>\n<p id='dbs'>\n";hidden_fields_get();$wc=on('mousedown','dbMouseDown').on('change','dbChange');echo"<label title='".'Database'."'>".'DB'.": ".($j?html_select("db",[""=>""]+group_system($j),DB,$wc):"<input name='db' value='".h(DB)."' autocapitalize='off' size='19'>\n")."</label>","<input type='submit' value='".'Use'."'".($j?" class='hidden'":"").">\n";if(support("scheme")){if($Dh!="db"&&DB!="")echo"<br><label>".'Schema'.": ".html_select("ns",[""=>""]+group_system(adminer()->schemas(),true),$_GET["ns"],$wc)."</label>";}foreach(["import","sql","schema","dump","privileges"]as$X){if(isset($_GET[$X])){echo
input_hidden($X);break;}}echo"</p></form>\n";}function
menuActions(array$ja,$Dh){return$ja;}function
tablesPrint(array$U){echo"<ul id='tables'".on('mouseover','menuOver').on('mouseout','menuOut').">";foreach($U
as$S=>$Q){$S="$S";$B=adminer()->tableName($Q);if($B!=""&&!$Q["dependent"])echo'<li><a href="'.h(ME).'select='.url_escape($S).'"'.bold($_GET["select"]==$S||$_GET["edit"]==$S,"select hover")." title='".'Select data'."'>".'select'."</a> ",(support("table")||support("indexes")?'<a href="'.h(ME).'table='.url_escape($S).'"'.bold(in_array($S,[$_GET["table"],$_GET["create"],$_GET["indexes"],$_GET["foreign"],$_GET["trigger"],$_GET["check"],$_GET["view"]]),(is_view($Q)?"view":"structure"))." title='".'Show structure'."'>$B</a>":"<span>$B</span>")."\n";}echo"</ul>\n";}function
showVariables(){return
show_variables();}function
showStatus(){return
show_status();}function
processList(){return
process_list();}function
killProcess($t){return
kill_process($t);}function
formatSizeValue($X){return
format_number($X);}}class
Plugins{private
static$append=['backwardKeys'=>true,'config'=>true,'dumpFormat'=>true,'dumpOutput'=>true,'editFunctions'=>true,'editRowPrint'=>true,];var$plugins;var$disabled=[];var$drivers=[];var$driverFiles=[];var$error='';private$hooks=[];function
__construct($Qj){$cd=SqlDriver::$drivers;$jf=" href='https://www.adminer.org/plugins/#use'".target_blank();if($Qj===null){$Qj=[];$Va="adminer-plugins";if(is_dir($Va)){foreach(glob("$Va/*.php")as$p){$ge=SqlDriver::$drivers;$this->includeOnce($p);foreach(array_diff_key(SqlDriver::$drivers,$ge)as$t=>$B)$this->driverFiles[$t]=$p;}}if(file_exists("$Va.php")){$Ef=$this->includeOnce("$Va.php");if(is_array($Ef)){foreach($Ef
as$x=>$Nj)$Qj[is_object($Nj)?get_class($Nj):$x]=$Nj;}else$this->error
.=sprintf('%s must <a%s>return an array</a>.',"<b>$Va.php</b>",$jf)."<br>";}foreach(get_declared_classes()as$_b){if(!$Qj[$_b]&&(preg_match('~^Adminer\w~i',$_b)||is_subclass_of($_b,'Adminer\Plugin'))){$Hk=new
\ReflectionClass($_b);$Zb=$Hk->getConstructor();if($Zb&&$Zb->getNumberOfRequiredParameters())$this->error
.=sprintf('<a%s>Configure</a> %s in %s.',$jf,"<b>$_b</b>","<b>$Va.php</b>")."<br>";else$Qj[$_b]=new$_b;}}}$Yf=array_filter($Qj,function($Nj){return!is_object($Nj);});if($Yf){$this->error
.=sprintf('Every plugin must <a%s>be an object</a>.',$jf)."<br>";$Qj=array_diff_key($Qj,$Yf);}$Gm=get_setting("plugins","adminer_config");foreach($Qj
as$x=>$Nj){if($Nj
instanceof
Plugin&&$Nj::$optional){$um=idx($Gm,get_class($Nj));if($um!==null?!$um:!$Nj->enabled){$this->disabled[]=$Nj;unset($Qj[$x]);}}}$this->drivers=array_diff_key(SqlDriver::$drivers,$cd);$this->plugins=$Qj;$oa=new
Adminer;$Qj[]=$oa;$Hk=new
\ReflectionObject($oa);foreach($Hk->getMethods()as$Ah){foreach($Qj
as$Nj){$B=$Ah->getName();if(method_exists($Nj,$B))$this->hooks[$B][]=$Nj;}}}function
includeOnce($p){return
include_once"./$p";}static
function
pluginName($Nj){return
preg_replace('~^ Adminer\\\\? ~','',preg_replace('~[A-Z]~',' $0',get_class($Nj)));}static
function
describe($Nj){$Kc=(method_exists($Nj,'description')?$Nj->description():"");if(!$Kc){$Hk=new
\ReflectionObject($Nj);if(preg_match('~^/[\s*]+(.+?)(?:\s*\*/)?$~m',$Hk->getDocComment(),$A))$Kc=$A[1];}$pl=(method_exists($Nj,'screenshot')?$Nj->screenshot():"");return
h($Kc).($pl?($Kc?" ":"")."(<a href='".h($pl)."'".target_blank().">".'screenshot'."</a>)":"");}static
function
checksum($p){$fe=str_replace("\r","",file_get_contents($p));$fe=preg_replace('~\n\tprotected \$translations = array\(.*?\n\t\);~s','',$fe);return
dechex(crc32($fe));}function
checksums(){$he=array_values($this->driverFiles);foreach($this->plugins
as$Nj){$Hk=new
\ReflectionObject($Nj);$he[]=$Hk->getFileName();}$I=[];foreach($he
as$p)$I[basename($p,'.php')]=self::checksum($p);return$I;}static
function
officialChecksums(){return['adminer.js'=>'a0599090','backward-keys'=>'1c017d59','before-unload'=>'9674d220','config'=>'bd5d79e5','dark-switcher'=>'8c201319','database-hide'=>'e304a899','designs'=>'c0a56b18','donation'=>'365aa745','dump-alter'=>'896b579e','dump-bz2'=>'c0d6de78','dump-date'=>'512aad63','dump-json'=>'f8aa6b99','dump-xml'=>'aedd2d3a','dump-zip'=>'96882e78','edit-foreign'=>'d04a0ac8','edit-textarea'=>'a178d7d9','editor-setup'=>'a7dc3a37','editor-views'=>'5c12b185','enum-option'=>'e9005cb0','file-upload'=>'c73ea1dd','foreign-system'=>'634ce119','frames'=>'b0e1d11a','highlight-codemirror'=>'ada4b569','highlight-monaco'=>'95cf93b3','highlight-prism'=>'19933b19','import-csv'=>'ecdf0092','login-ip'=>'57ce81f5','login-otp'=>'d8ae9ea2','login-passkey'=>'c14ec766','login-password-less'=>'e150daac','login-reverse-proxy'=>'24558ea2','login-servers'=>'3bf04d85','login-ssl'=>'c49b04dc','login-table'=>'f3b6e8e','menu-links'=>'55b9b15c','name-patterns'=>'84c10d09','remote-color'=>'c5e74631','row-numbers'=>'aed57871','select-email'=>'c33a2661','select-expression'=>'d743138e','select-foreign'=>'2c6bb6c3','select-image'=>'19dd2499','slugify'=>'7b422f0e','sql-gemini'=>'d65d01df','sql-log'=>'b9aa4ea6','sql-url-length'=>'cd70f1a0','table-indexes-structure'=>'e0b1433','table-structure'=>'f71ec61b','tables-filter'=>'2729bf7','timeout'=>'9e9bce60','version-github'=>'627cadf9','version-noverify'=>'966937e9','clickhouse'=>'86349dfc','elastic'=>'bd58c6f1','firebird'=>'43b76aae','igdb'=>'f5829009','imap'=>'bf453795','mongo'=>'5ba1893c','redis'=>'5ffa6741','simpledb'=>'b32161b0',];}function
__call($B,array$rj){$Da=[];foreach($rj
as$x=>$X)$Da[]=&$rj[$x];$I=null;foreach($this->hooks[$B]as$Nj){$Y=call_user_func_array([$Nj,$B],$Da);if($Y!==null){if(!self::$append[$B])return$Y;$I=$Y+(array)$I;}}return$I;}}abstract
class
Plugin{static$optional=false;var$enabled=true;protected$translations=[];function
disable(){$this->enabled=false;return$this;}function
description(){return$this->lang('');}function
screenshot(){return"";}protected
function
lang($u,$pi=null){$Da=func_get_args();$Da[0]=idx($this->translations[LANG],$u)?:$u;return
call_user_func_array('Adminer\lang_format',$Da);}}class
Password{private$password_hash;private$password_matches=null;function
__construct($Ej){$this->password_hash=$Ej;}function
description(){return'Require a password verified by Adminer';}function
credentials(){$E=get_password();return[SERVER,$_GET["username"],($this->passwordMatches($E)&&!password_required()?"":$E)];}function
login($Vg,#[\SensitiveParameter]
$E){if($this->passwordMatches($E))return
true;if(!Driver::$passwords||!password_required())return
false;}protected
function
passwordMatches($E){if($this->password_matches===null)$this->password_matches=(function_exists('password_verify')&&password_verify(strval($E),$this->password_hash));return$this->password_matches;}}Adminer::$instance=(function_exists('adminer_object')?adminer_object():(is_dir("adminer-plugins")||file_exists("adminer-plugins.php")?new
Plugins(null):new
Adminer));SqlDriver::$drivers=["server"=>"MySQL / MariaDB"]+SqlDriver::$drivers;if(!defined('Adminer\DRIVER')){define('Adminer\DRIVER',"server");if(extension_loaded("mysqli")&&$_GET["ext"]!="pdo"){class
Db
extends
\mysqli{static$instance;var$extension="MySQLi",$flavor='';function
__construct(){parent::init();}function
attach(array$N,$W,#[\SensitiveParameter]
$E){mysqli_report(MYSQLI_REPORT_OFF);$Rj=$N["port"];$td=("$N[host]$Rj$N[socket]"=="");$tm=adminer()->connectSsl();$mo=($tm&&($tm['key']||$tm['cert']||$tm['ca']||isset($tm['verify'])));if($mo)$this->ssl_set($tm['key'],$tm['cert'],$tm['ca'],'','');$I=@$this->real_connect((!$td?$N["host"]:ini_get("mysqli.default_host")),(!$td||$W!=""?$W:ini_get("mysqli.default_user")),(!$td||$W.$E!=""?$E:ini_get("mysqli.default_pw")),null,($Rj!=""?intval($Rj):ini_get("mysqli.default_port")),($Rj!=""?null:$N["socket"]),($mo?($tm['verify']!==false?MYSQLI_CLIENT_SSL:64):0));$this->options(MYSQLI_OPT_LOCAL_INFILE,0);return($I?'':$this->error);}function
set_charset($pb){if($this->send_charset($pb))return
true;$this->send_charset('utf8');return$this->query("SET NAMES $pb");}private
function
send_charset($pb){return
adminer()->executeQuery("SET NAMES $pb",function()use($pb){return
parent::set_charset($pb);});}function
select_db($vc){return
adminer()->executeQuery("USE ".idf_escape($vc),function()use($vc){return
parent::select_db($vc);});}function
query($G,$Vk=MYSQLI_STORE_RESULT){return
adminer()->executeQuery($G,function()use($G,$Vk){return
parent::query($G,$Vk);});}function
multi_query($G){return
adminer()->executeQuery($G,function()use($G){return
parent::multi_query($G);});}function
next_result(){return
self::more_results()&&(parent::next_result()||$this->errno);}function
quote($R){return"'".$this->escape_string($R)."'";}function
inTransaction(){return
false;}function
begin(){return(method_exists($this,'begin_transaction')?adminer()->executeQuery("BEGIN",function(){return$this->begin_transaction();}):!!$this->query("BEGIN"));}function
commit($pe=0,$B=null){return
adminer()->executeQuery("COMMIT",function(){return
parent::commit();});}function
rollback($pe=0,$B=null){return
adminer()->executeQuery("ROLLBACK",function(){return
parent::rollback();});}}}elseif(extension_loaded("mysql")&&!((ini_bool("sql.safe_mode")||ini_bool("mysql.allow_local_infile"))&&extension_loaded("pdo_mysql"))){class
Db
extends
SqlDb{private$link;function
attach(array$N,$W,#[\SensitiveParameter]
$E){if(ini_bool("mysql.allow_local_infile"))return
sprintf('Disable %s or enable the %s or %s extension.',"'mysql.allow_local_infile'","MySQLi","PDO_MySQL");$Rj="$N[port]$N[socket]";$B=$N["host"].($Rj!=""?":$Rj":"");$this->link=@mysql_connect(($B!=""?$B:ini_get("mysql.default_host")),($B.$W!=""?$W:ini_get("mysql.default_user")),($B.$W.$E!=""?$E:ini_get("mysql.default_password")),true,131072);if(!$this->link)return
mysql_error();$this->server_info=mysql_get_server_info($this->link);return'';}function
set_charset($pb){return$this->send_charset($pb)||$this->send_charset('utf8');}private
function
send_charset($pb){return
adminer()->executeQuery("SET NAMES $pb",function()use($pb){return
mysql_set_charset($pb,$this->link);});}function
quote($R){return"'".mysql_real_escape_string($R,$this->link)."'";}function
select_db($vc){return
adminer()->executeQuery("USE ".idf_escape($vc),function()use($vc){return
mysql_select_db($vc,$this->link);});}function
query($G,$Rn=false){$H=adminer()->executeQuery($G,function()use($G,$Rn){return@($Rn?mysql_unbuffered_query($G,$this->link):mysql_query($G,$this->link));});$this->error="";if(!$H){$this->errno=mysql_errno($this->link);$this->error=mysql_error($this->link);return
false;}if($H===true){$this->affected_rows=mysql_affected_rows($this->link);$this->info=mysql_info($this->link);return
true;}return
new
Result($H);}}class
Result{var$num_rows;private$result;private$offset=0;function
__construct($H){$this->result=$H;$this->num_rows=mysql_num_rows($H);}function
fetch_assoc(){return
mysql_fetch_assoc($this->result);}function
fetch_row(){return
mysql_fetch_row($this->result);}function
fetch_field(){$I=mysql_fetch_field($this->result,$this->offset++);$I->orgtable=$I->table;$I->native_type=idx(["string"=>"varchar","real"=>"double"],$I->type,$I->type);return$I;}}}elseif(extension_loaded("pdo_mysql")){class
Db
extends
PdoDb{var$extension="PDO_MySQL";function
attach(array$N,$W,#[\SensitiveParameter]
$E){$Ri=[\PDO::MYSQL_ATTR_LOCAL_INFILE=>false];if(isset($_GET["select"]))$Ri[1012]=false;$tm=adminer()->connectSsl();if($tm){if($tm['key'])$Ri[\PDO::MYSQL_ATTR_SSL_KEY]=$tm['key'];if($tm['cert'])$Ri[\PDO::MYSQL_ATTR_SSL_CERT]=$tm['cert'];if($tm['ca'])$Ri[\PDO::MYSQL_ATTR_SSL_CA]=$tm['ca'];if(isset($tm['verify']))$Ri[\PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT]=$tm['verify'];}$qf=$N["host"];$Rj=$N["port"];$bm=$N["socket"];return$this->dsn("mysql:charset=utf8".($qf!=""?";host=$qf":'').($Rj!=""?";port=$Rj":($bm!=""?";unix_socket=$bm":"")),$W,$E,$Ri);}function
set_charset($pb){return$this->query("SET NAMES $pb");}function
select_db($vc){return$this->query("USE ".idf_escape($vc));}function
query($G,$Rn=false){$this->pdo->setAttribute(\PDO::MYSQL_ATTR_USE_BUFFERED_QUERY,!$Rn);return
parent::query($G,$Rn);}}}class
Driver
extends
SqlDriver{static$extensions=["MySQLi","MySQL","PDO_MySQL"];static$jush="sql";static$serverSocket=true;var$unsigned=["unsigned","zerofill","unsigned zerofill"];var$functions=["char_length","date","from_unixtime","lower","round","floor","ceil","sec_to_time","time_to_sec","upper"];var$grouping=["avg","count","count distinct","group_concat","max","min","sum"];var$partitionBy=["HASH","LINEAR HASH","KEY","LINEAR KEY","RANGE","LIST"];function
operators($Km){return["=","<",">","<=",">=","!=","&","LIKE","LIKE %%","REGEXP","IN","BETWEEN","FIND_IN_SET","IS NULL","NOT LIKE","NOT REGEXP","NOT IN","IS NOT NULL","SQL"];}static
function
connect($N,$W,#[\SensitiveParameter]
$E){$g=parent::connect($N,$W,$E);if(is_string($g)){if(function_exists('iconv')&&!is_utf8($g)&&strlen($kl=iconv("windows-1252","utf-8//IGNORE",$g))>strlen($g))$g=$kl;return$g;}$g->set_charset(charset($g));$g->query("SET sql_quote_show_create = 1, autocommit = 1");$g->flavor=(preg_match('~MariaDB~',$g->server_info)?'maria':'mysql');add_driver(DRIVER,($g->flavor=='maria'?"MariaDB":"MySQL"));return$g;}function
__construct(Db$g){parent::__construct($g);$this->types=['Numbers'=>["tinyint"=>3,"smallint"=>5,"mediumint"=>8,"int"=>10,"bigint"=>20,"decimal"=>66,"float"=>12,"double"=>21],'Date and time'=>["date"=>10,"datetime"=>19,"timestamp"=>19,"time"=>10,"year"=>4],'Strings'=>["char"=>255,"varchar"=>65535,"tinytext"=>255,"text"=>65535,"mediumtext"=>16777215,"longtext"=>4294967295],'Lists'=>["enum"=>65535,"set"=>64],'Binary'=>["bit"=>20,"binary"=>255,"varbinary"=>65535,"tinyblob"=>255,"blob"=>65535,"mediumblob"=>16777215,"longblob"=>4294967295],'Geometry'=>["geometry"=>0,"point"=>0,"linestring"=>0,"polygon"=>0,"multipoint"=>0,"multilinestring"=>0,"multipolygon"=>0,"geometrycollection"=>0],];$this->insertFunctions=["char"=>"md5/sha1/password/encrypt/uuid","binary"=>"md5/sha1","date|time"=>"now",];$this->editFunctions=[number_type()=>"+/-","date"=>"+ interval/- interval","time"=>"addtime/subtime","char|text"=>"concat",];if(min_version('5.7.8',10.2,$g))$this->types['Strings']["json"]=4294967295;if(min_version('',10.7,$g)){$this->types['Strings']["uuid"]=128;$this->insertFunctions['uuid']='uuid';}if(min_version('',10.5,$g)){$this->types['Network']["inet6"]=39;if(min_version('','10.10',$g))$this->types['Network']["inet4"]=15;}if(min_version(9,11.7,$g))$this->types['Numbers']["vector"]=16383;if(min_version(5.7,10.2,$g))$this->generated=["STORED","VIRTUAL"];}function
unconvertFunction(array$n){return(preg_match("~binary~",$n["type"])?"<code class='jush-sql'>UNHEX</code>":($n["type"]=="bit"?doc_link(['sql'=>'bit-value-literals.html'],"<code>b''</code>"):($n["type"]=="vector"?"<code class='jush-sql'>".($this->conn->flavor=='maria'?"VEC_FromText":"STRING_TO_VECTOR")."</code>":(preg_match("~geom|point|linestring|polygon~",$n["type"])?"<code class='jush-sql' title='SRID=4326;POINT(1 2)'>".(min_version(8)?"ST_":"")."GeomFromText</code>":""))));}function
insert($S,array$O){return($O?parent::insert($S,$O):queries("INSERT INTO ".table($S)." ()\nVALUES ()"));}function
insertUpdate($S,array$K,array$ek){$e=array_keys(reset($K));$Zj="INSERT INTO ".table($S)." (".implode(", ",$e).") VALUES\n";$yo=[];foreach($e
as$x)$yo[$x]="$x = VALUES($x)";$Cm="\nON DUPLICATE KEY UPDATE ".implode(", ",$yo);$yo=[];$y=0;foreach($K
as$O){$Y="(".implode(", ",$O).")";if($yo&&(strlen($Zj)+$y+strlen($Y)+strlen($Cm)>1e6)){if(!queries($Zj.implode(",\n",$yo).$Cm))return
false;$yo=[];$y=0;}$yo[]=$Y;$y+=strlen($Y)+2;}return
queries($Zj.implode(",\n",$yo).$Cm);}function
slowQuery($G,$nn){if(min_version('5.7.8','10.1.2')){if($this->conn->flavor=='maria')return"SET STATEMENT max_statement_time=$nn FOR $G";elseif(preg_match('~^(SELECT\b)(.+)~is',$G,$A))return"$A[1] /*+ MAX_EXECUTION_TIME(".($nn*1000).") */ $A[2]";}}function
convertColumn($u,array$n){if(preg_match("~binary~",$n["type"]))return"HEX($u)";if($n["type"]=="bit")return"BIN($u + 0)";if($n["type"]=="vector")return($this->conn->flavor=='maria'?"VEC_ToText":"VECTOR_TO_STRING")."($u)";if(preg_match("~geom|point|linestring|polygon~",$n["type"])){$Zj=(min_version(8)?"ST_":"");$sm=$Zj."SRID($u)";return"CONCAT(IF($sm, CONCAT('SRID=', $sm, ';'), ''), $Zj"."AsWKT($u))";}return"";}function
convertSearch($u,array$X,array$n){return($this->convertColumn($u,$n)?:(preg_match('~'.text_type().'~',$n["type"])&&!preg_match("~^utf8~",$n["collation"])&&preg_match('~[\x80-\xFF]~',$X['val'])?"CONVERT($u USING ".charset($this->conn).")":$u));}function
typeName(\stdClass$n){$B=parent::typeName($n);if($B!=""){$Qn=["TINY"=>"tinyint","SHORT"=>"smallint","LONG"=>"int","INT24"=>"mediumint","LONGLONG"=>"bigint","NEWDECIMAL"=>"decimal","VAR_STRING"=>"varchar","STRING"=>"char",];return
idx($Qn,$B,strtolower($B));}$Qn=["decimal","tinyint","smallint","int","float","double",7=>"timestamp","bigint","mediumint","date","time","datetime","year",15=>"varchar","bit",242=>"vector",245=>"json","decimal","enum","set","tinytext","mediumtext","longtext","text","varchar","char","geometry",];$I=idx($Qn,$n->type,"");return($n->charsetnr==63?str_replace(["text","varchar","char"],["blob","varbinary","binary"],$I):$I);}function
quoteBinary($kl){return"X".q(bin2hex($kl));}function
md5($d,array$n){if(is_blob($n)||preg_match('~'.text_type().'~',$n["type"]))return"MD5(".(is_blob($n)||preg_match("~^utf8~",$n["collation"])?$d:"CONVERT($d USING ".charset($this->conn).")").")";}function
warnings(){$H=$this->conn->query("SHOW WARNINGS");if($H&&$H->num_rows){ob_start();print_select_result($H);return
ob_get_clean();}}function
errorLine($G){return(preg_match('~ at line (\d+)$~',$this->conn->error,$A)?(int)$A[1]:0);}function
tableHelp($B,$ig=false){$Xg=($this->conn->flavor=='maria');if(information_schema(DB))return
strtolower(str_replace("_","-",DB)."-".($Xg?"$B-table/":str_replace("_","-",$B)."-table.html"));if(DB=="sys")return($Xg?"sys-schema/":strtolower("sys-".str_replace("_","-",preg_replace('~^x\$~','',$B)).".html"));if(DB=="mysql")return($Xg?"mysql$B-table/":"system-schema.html");}function
partitionsInfo($S){$Be="FROM information_schema.PARTITIONS WHERE TABLE_SCHEMA = ".q(DB)." AND TABLE_NAME = ".q($S);$H=$this->conn->query("SELECT PARTITION_METHOD, PARTITION_EXPRESSION, PARTITION_ORDINAL_POSITION $Be ORDER BY PARTITION_ORDINAL_POSITION DESC LIMIT 1");$J=($H?$H->fetch_row():null);if(!$J)return[];$I=[];list($I["partition_by"],$I["partition"],$I["partitions"])=$J;$Aj=get_key_vals("SELECT PARTITION_NAME, PARTITION_DESCRIPTION $Be AND PARTITION_NAME != '' ORDER BY PARTITION_ORDINAL_POSITION");$I["partition_names"]=array_keys($Aj);$I["partition_values"]=array_values($Aj);return$I;}function
checkConstraints($S){$I=parent::checkConstraints($S);return($this->conn->flavor=='maria'?$I:array_map('stripslashes',$I));}function
hasCStyleEscapes(){static$fb;if($fb===null){$nm=get_val("SHOW VARIABLES LIKE 'sql_mode'",1,$this->conn);$fb=(strpos($nm,'NO_BACKSLASH_ESCAPES')===false);}return$fb;}function
hasEstimatedRows(){return
true;}function
isSystem($k,$L=""){return
information_schema($k,$L)||in_array($k,["mysql","sys"]);}function
lineComment(){return"#|-- ";}function
blockComment(){return'/\*(?!'.($this->conn->flavor=='maria'?'M?':'').'(?:!|\z))';}function
quoteStart(){return"`|".parent::quoteStart();}function
quoteEnd($P){return($P=='`'?'`':parent::quoteEnd($P));}function
engines(){$I=[];foreach(get_rows("SHOW ENGINES")as$J){if(preg_match("~YES|DEFAULT~",$J["Support"]))$I[]=$J["Engine"];}return$I;}function
indexAlgorithms(array$Km){return(preg_match('~^(MEMORY|NDB)$~',$Km["Engine"])?["HASH","BTREE"]:[]);}}function
idf_escape($u){return"`".str_replace("`","``",$u)."`";}function
table($u){return
idf_escape($u);}function
get_databases($re){$I=get_session("dbs");if($I===null){$G="SELECT SCHEMA_NAME FROM information_schema.SCHEMATA ORDER BY SCHEMA_NAME";$P=microtime(true);$I=($re?slow_query($G):get_vals($G));if(microtime(true)-$P>0.1){restart_session();set_session("dbs",$I);stop_session();}}return$I;}function
limit($G,$Z,$z,$xi=0,$Dl=" "){return" $G$Z".($z?$Dl."LIMIT $z".($xi?" OFFSET $xi":""):"");}function
limit1($S,$G,$Z,$Dl="\n"){return
limit($G,$Z,1,0,$Dl);}function
db_collation($k,array$Hb){static$I;if($I===null)$I=get_key_vals("SELECT SCHEMA_NAME, DEFAULT_COLLATION_NAME FROM information_schema.SCHEMATA");return$I[$k];}function
logged_user(){return
get_val("SELECT CURRENT_USER()");}function
tables_list(){return
get_key_vals("SELECT TABLE_NAME, TABLE_TYPE FROM information_schema.TABLES WHERE TABLE_SCHEMA = DATABASE() ORDER BY TABLE_NAME");}function
count_tables(array$j){$I=[];foreach($j
as$k)$I[$k]=count(get_vals("SHOW TABLES IN ".idf_escape($k)));return$I;}function
table_status($B="",$Xd=false){$I=[];$G="SELECT ENGINE AS Engine, TABLE_NAME AS Name, TABLE_COMMENT AS Comment FROM information_schema.TABLES WHERE TABLE_SCHEMA = DATABASE() ".($B!=""?"AND TABLE_NAME = ".q($B):"ORDER BY Name");$L=[];foreach(($Xd?[]:get_rows($G))as$J)$L[$J["Name"]]=$J;$dk=null;foreach(get_rows($Xd?$G:"SHOW TABLE STATUS".($B!=""?" LIKE ".q(addcslashes($B,"%_\\")):""))as$J){$fj=idx($L,$J["Name"]);if($fj){if($J["Comment"]!==$fj["Comment"]&&$J["Comment"]!==$dk)$J["Error"]=$J["Comment"];$dk=$J["Comment"];$J["Comment"]=$fj["Comment"];$J["Engine"]=$fj["Engine"];}if($J["Engine"]=="InnoDB")$J["Comment"]=preg_replace('~(?:(.+); )?InnoDB free: .*~','\1',$J["Comment"]);if(!isset($J["Engine"]))$J["Comment"]="";if($B!="")$J["Name"]=$B;$I[$J["Name"]]=$J;}return$I;}function
is_view(array$T){return$T["Engine"]===null;}function
fk_support(array$T){return
preg_match('~InnoDB|IBMDB2I'.(min_version(5.6)?'|NDB':'').'~i',$T["Engine"]);}function
parse_type($Ee){preg_match('~^([^( ]+)(?:\((.+)\))?( unsigned)?( zerofill)?$~',$Ee,$A);return[$A[1],$A[2],ltrim($A[3].$A[4])];}function
fields($S){$Xg=(connection()->flavor=='maria');$I=[];foreach(get_rows("SELECT * FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ".q($S)." ORDER BY ORDINAL_POSITION")as$J){$n=$J["COLUMN_NAME"];$V=$J["COLUMN_TYPE"];$Je=$J["GENERATION_EXPRESSION"];$Ud=$J["EXTRA"];preg_match('~^(VIRTUAL|PERSISTENT|STORED)~',$Ud,$Ie);list($Pn,$y,$ao)=parse_type($V);$l=$J["COLUMN_DEFAULT"];$Cc=false;if($l!=""){$zk=$Xg;if($Xg)$Cc=!preg_match("~^('(?:[^'\\\\]|\\\\.|'')*'|NULL|[-+]?[\\d.]+)$~s",$l);elseif(preg_match('~text|json~',$Pn)||preg_match('~\bDEFAULT_GENERATED\b~',$Ud)){$l=stripslashes($l);$zk=preg_match("~^(_\\w+)?('(?:[^'\\\\]|\\\\.|'')*')$~s",$l,$A);if($zk)$l=$A[2];else$Cc=true;}elseif(preg_match("~^[bx]'[\\da-f]*'$~i",$l))$Cc=true;if($zk)$l=($l=="NULL"?null:(preg_match("~^'.*'$~s",$l)?stripslashes(idf_unescape($l)):$l));if(preg_match('~binary~',$Pn)&&preg_match("~^(?:0x(\\w*)|x'(\\w*)')$~",$l,$A)){$l=pack("H*",$A[1].idx($A,2));$Cc=false;}}$I[$n]=["field"=>$n,"full_type"=>$V,"type"=>$Pn,"length"=>$y,"unsigned"=>$ao,"default"=>($Ie?($Xg?$Je:stripslashes($Je)):$l),"default_sql"=>(!$Ie&&$Cc),"null"=>($J["IS_NULLABLE"]=="YES"),"auto_increment"=>($Ud=="auto_increment"),"on_update"=>(preg_match('~\bon update current_timestamp\b~i',$Ud)?"CURRENT_TIMESTAMP":""),"collation"=>$J["COLLATION_NAME"],"privileges"=>array_flip(explode(",","$J[PRIVILEGES],where,order")),"comment"=>$J["COLUMN_COMMENT"],"primary"=>($J["COLUMN_KEY"]=="PRI"),"generated"=>($Ie[1]=="PERSISTENT"?"STORED":$Ie[1]),"srid"=>$J["SRS_ID"],];}return$I;}function
indexes($S,$h=null){$I=[];foreach(get_rows("SHOW INDEX FROM ".table($S),$h)as$J){$B=$J["Key_name"];$I[$B]["type"]=($B=="PRIMARY"?"PRIMARY":($J["Index_type"]=="FULLTEXT"?"FULLTEXT":($J["Non_unique"]?(preg_match('~^(SPATIAL|VECTOR)$~',$J["Index_type"])?$J["Index_type"]:"INDEX"):"UNIQUE")));$I[$B]["columns"][]=$J["Column_name"];$I[$B]["lengths"][]=($J["Index_type"]=="SPATIAL"?null:$J["Sub_part"]);$I[$B]["descs"][]=null;$I[$B]["algorithm"]=$J["Index_type"];}return$I;}function
foreign_keys($S){static$Ij='(?:`(?:[^`]|``)+`|"(?:[^"]|"")+")';$I=[];$jc=get_val("SHOW CREATE TABLE ".table($S),1);if($jc){preg_match_all("~CONSTRAINT ($Ij) FOREIGN KEY ?\\(((?:$Ij,? ?)+)\\) REFERENCES ($Ij)(?:\\.($Ij))? \\(((?:$Ij,? ?)+)\\)(?: ON DELETE (".driver()->onActions."))?(?: ON UPDATE (".driver()->onActions."))?~",$jc,$ah,PREG_SET_ORDER);foreach($ah
as$A){preg_match_all("~$Ij~",$A[2],$fm);preg_match_all("~$Ij~",$A[5],$cn);$I[idf_unescape($A[1])]=["db"=>idf_unescape($A[4]!=""?$A[3]:$A[4]),"table"=>idf_unescape($A[4]!=""?$A[4]:$A[3]),"source"=>array_map('Adminer\idf_unescape',$fm[0]),"target"=>array_map('Adminer\idf_unescape',$cn[0]),"on_delete"=>($A[6]?:"RESTRICT"),"on_update"=>($A[7]?:"RESTRICT"),];}}return$I;}function
view($B){return["select"=>preg_replace('~^(?:[^`]|`[^`]*`)*\s+AS\s+~isU','',get_val("SHOW CREATE VIEW ".table($B),1))];}function
collations(){$I=[];foreach(get_rows("SHOW COLLATION")as$J)$I[$J["Charset"]][]=$J["Collation"];ksort($I);foreach($I
as$x=>$X)sort($I[$x]);return$I;}function
information_schema($k,$L=""){return($k=="information_schema")||(min_version(5.5)&&$k=="performance_schema");}function
error(){return
h(preg_replace('~^You have an error.*syntax to use~U',"Syntax error",connection()->error));}function
create_database($k,$Gb){return
queries("CREATE DATABASE ".idf_escape($k).($Gb?" COLLATE ".q($Gb):""));}function
drop_databases(array$j){$I=apply_queries("DROP DATABASE",$j,'Adminer\idf_escape');restart_session();set_session("dbs",null);return$I;}function
rename_database($B,$Gb){$I=false;if(create_database($B,$Gb)){$U=[];$Co=[];foreach(tables_list()as$S=>$V){if($V=='VIEW')$Co[]=$S;else$U[]=$S;}$I=(!$U&&!$Co)||move_tables($U,$Co,$B);drop_databases($I?[DB]:[]);}return$I;}function
auto_increment(){$Ma=" PRIMARY KEY";if($_GET["create"]!=""&&$_POST["auto_increment_col"]){foreach(indexes($_GET["create"])as$v){if(in_array($_POST["fields"][$_POST["auto_increment_col"]]["orig"],$v["columns"],true)){$Ma="";break;}if($v["type"]=="PRIMARY")$Ma=" UNIQUE";}}return" AUTO_INCREMENT$Ma";}function
alter_table($S,$B,array$o,array$te,$f,$wd,$Gb,$La,$_j){$b=[];foreach($o
as$n){if($n[1]){$l=$n[1][3];if(preg_match('~ GENERATED~',$l)){$n[1][3]=(connection()->flavor=='maria'?"":$n[1][2]);$n[1][2]=$l;}$b[]=($S!=""?($n[0]!=""?"CHANGE ".idf_escape($n[0]):"ADD"):" ")." ".implode($n[1]).($S!=""?$n[2]:"");}else$b[]="DROP ".idf_escape($n[0]);}$b=array_merge($b,$te);$Q=($f!==null?" COMMENT=".q($f):"").($wd?" ENGINE=".q($wd):"").($Gb?" COLLATE ".q($Gb):"").($La!=""?" AUTO_INCREMENT=$La":"");if($_j){$Aj=[];if($_j["partition_by"]=='RANGE'||$_j["partition_by"]=='LIST'){foreach($_j["partition_names"]as$x=>$X){$Y=$_j["partition_values"][$x];$Aj[]="\n  PARTITION ".idf_escape($X)." VALUES ".($_j["partition_by"]=='RANGE'?"LESS THAN":"IN").($Y!=""?" ($Y)":" MAXVALUE");}}$Q
.="\nPARTITION BY $_j[partition_by]($_j[partition])";if($Aj)$Q
.=" (".implode(",",$Aj)."\n)";elseif($_j["partitions"])$Q
.=" PARTITIONS ".(+$_j["partitions"]);}elseif($_j===null)$Q
.="\nREMOVE PARTITIONING";if($S=="")return
queries("CREATE TABLE ".table($B)." (\n".implode(",\n",$b)."\n)$Q");if($S!=$B)$b[]="RENAME TO ".table($B);if($Q)$b[]=ltrim($Q);return($b?queries("ALTER TABLE ".table($S)."\n".implode(",\n",$b)):true);}function
alter_indexes($S,$b){$nb=[];foreach($b
as$X)$nb[]=($X[2]=="DROP"?"\nDROP INDEX ".idf_escape($X[1]):"\nADD $X[0] ".($X[0]=="PRIMARY"?"KEY ":"").($X[1]!=""?idf_escape($X[1])." ":"")."(".implode(", ",$X[2]).")");return
queries("ALTER TABLE ".table($S).implode(",",$nb));}function
truncate_tables(array$U){return
apply_queries("TRUNCATE TABLE",$U);}function
drop_views(array$Co){return
queries("DROP VIEW ".implode(", ",array_map('Adminer\table',$Co)));}function
drop_tables(array$U){return
queries("DROP TABLE ".implode(", ",array_map('Adminer\table',$U)));}function
move_tables(array$U,array$Co,$cn){$Ok=[];foreach($U
as$S)$Ok[]=table($S)." TO ".idf_escape($cn).".".table($S);if(!$Ok||queries("RENAME TABLE ".implode(", ",$Ok))){$Gc=[];foreach($Co
as$S)$Gc[table($S)]=view($S);connection()->select_db($cn);$k=idf_escape(DB);foreach($Gc
as$B=>$Bo){if(!queries("CREATE VIEW $B AS ".str_replace(" $k."," ",$Bo["select"]))||!queries("DROP VIEW $k.$B"))return
false;}return
true;}return
false;}function
copy_tables(array$U,array$Co,$cn){queries("SET sql_mode = 'NO_AUTO_VALUE_ON_ZERO'");foreach($U
as$S){$B=($cn==DB?table("copy_$S"):idf_escape($cn).".".table($S));if(($_POST["overwrite"]&&!queries("\nDROP TABLE IF EXISTS $B"))||!queries("CREATE TABLE $B LIKE ".table($S))||!queries("INSERT INTO $B SELECT * FROM ".table($S)))return
false;foreach(get_rows("SHOW TRIGGERS LIKE ".q(addcslashes($S,"%_\\")))as$J){$Fn=$J["Trigger"];list($Gd,$si)=trigger_event($J);if(!queries("CREATE TRIGGER ".($cn==DB?idf_escape("copy_$Fn"):idf_escape($cn).".".idf_escape($Fn))." $J[Timing] $Gd".($si!=""?" $si":"")." ON $B FOR EACH ROW\n$J[Statement];"))return
false;}}foreach($Co
as$S){$B=($cn==DB?table("copy_$S"):idf_escape($cn).".".table($S));$Bo=view($S);if(($_POST["overwrite"]&&!queries("DROP VIEW IF EXISTS $B"))||!queries("CREATE VIEW $B AS $Bo[select]"))return
false;}return
true;}function
trigger_event(array$J){$Id=explode(",",$J["Event"]);$I=[];foreach(["DELETE","INSERT","UPDATE"]as$Gd){if(in_array($Gd,$Id))$I[]=$Gd;}$I=implode(" OR ",$I);if(in_array("UPDATE",$Id)&&min_version('','12.0.1')&&preg_match('~\s(?:BEFORE|AFTER)\s+(.+?)\s+ON\s~is',get_val("SHOW CREATE TRIGGER ".idf_escape($J["Trigger"]),2),$A)&&preg_match('~\bOF\s+(.+)~is',$A[1],$si))return["$I OF",$si[1]];return[$I,""];}function
trigger($B,$S){if($B=="")return[];$K=get_rows("SHOW TRIGGERS WHERE `Trigger` = ".q($B));$I=reset($K);if($I)list($I["Event"],$I["Of"])=trigger_event($I);return($I?:[]);}function
triggers($S){$I=[];foreach(get_rows("SHOW TRIGGERS LIKE ".q(addcslashes($S,"%_\\")))as$J){list($Gd)=trigger_event($J);$I[$J["Trigger"]]=[$J["Timing"],$Gd];}return$I;}function
trigger_options(){return["Timing"=>["BEFORE","AFTER"],"Event"=>(min_version('','12.0.1')?["INSERT","UPDATE","UPDATE OF","DELETE","INSERT OR UPDATE","INSERT OR UPDATE OF","DELETE OR INSERT","DELETE OR UPDATE","DELETE OR UPDATE OF","DELETE OR INSERT OR UPDATE","DELETE OR INSERT OR UPDATE OF",]:["INSERT","UPDATE","DELETE"]),"Type"=>["FOR EACH ROW"],];}function
routine($B,$V){$K=get_rows("SELECT PARAMETER_NAME, DTD_IDENTIFIER, PARAMETER_MODE, COLLATION_NAME".(support("routine_default")?", PARAMETER_DEFAULT":"")."
FROM information_schema.PARAMETERS
WHERE SPECIFIC_SCHEMA = DATABASE() AND ROUTINE_TYPE = '$V' AND SPECIFIC_NAME = ".q($B)."
ORDER BY ORDINAL_POSITION");$o=[];foreach($K
as$J){$Ee=$J["DTD_IDENTIFIER"];list($Pn,$y,$ao)=parse_type($Ee);$o[]=["field"=>$J["PARAMETER_NAME"],"type"=>$Pn,"length"=>$y,"unsigned"=>$ao,"null"=>true,"full_type"=>$Ee,"inout"=>($V=="FUNCTION"?"":$J["PARAMETER_MODE"]),"collation"=>$J["COLLATION_NAME"],"default"=>$J["PARAMETER_DEFAULT"],];}$I=connection()->query("SELECT
	ROUTINE_COMMENT comment,
	ROUTINE_DEFINITION definition,
	LOWER(EXTERNAL_LANGUAGE) language,
	IF(DEFINER = CURRENT_USER(), '', DEFINER) definer,
	IF(IS_DETERMINISTIC = 'YES', 'DETERMINISTIC', 'NOT DETERMINISTIC') is_deterministic,
	SQL_DATA_ACCESS data_access,
	CONCAT('SQL SECURITY ', SECURITY_TYPE) security
FROM information_schema.ROUTINES
WHERE ROUTINE_SCHEMA = DATABASE() AND ROUTINE_TYPE = '$V' AND ROUTINE_NAME = ".q($B))->fetch_assoc();if(!$I)return[];if($I['language']!='javascript'&&preg_match('~^[^\'"]+(?=[\'"])~',$I['definition'],$A)){$i=get_val("SHOW CREATE $V ".idf_escape($B),2);$F=strpos($i,"\n$A[0]");if($F)$I['definition']=substr($i,$F+1);}$I['options']=["DEFINER"=>$I['definer'],"DETERMINISTIC"=>$I['is_deterministic'],"SQL_DATA_ACCESS"=>$I['data_access'],"SQL_SECURITY"=>$I['security'],"COMMENT"=>$I['comment'],];if($o&&$o[0]['field']=='')$I['returns']=array_shift($o);$I['fields']=$o;return$I;}function
routines(){return
get_rows("SELECT SPECIFIC_NAME, ROUTINE_NAME, ROUTINE_TYPE, DTD_IDENTIFIER FROM information_schema.ROUTINES WHERE ROUTINE_SCHEMA = DATABASE()");}function
routine_languages(){return(min_version(9,99)?["sql"=>"sql","javascript"=>"js"]:[]);}function
routine_options($bl){return["DEFINER"=>[],"DETERMINISTIC"=>["NOT DETERMINISTIC","DETERMINISTIC"],"SQL_DATA_ACCESS"=>["CONTAINS SQL","NO SQL","READS SQL DATA","MODIFIES SQL DATA"],"SQL_SECURITY"=>["SQL SECURITY DEFINER","SQL SECURITY INVOKER"],"COMMENT"=>[],];}function
routine_id($B,array$J){return
idf_escape($B);}function
last_id($H){return
get_val("SELECT LAST_INSERT_ID()");}function
explain(Db$g,$G){return$g->query("EXPLAIN ".(min_version(5.7)?"":"PARTITIONS ").$G);}function
found_rows(array$T,array$Z){return($Z||$T["Engine"]!="InnoDB"?null:$T["Rows"]);}function
create_sql($S,$La,$Am){$I=get_val("SHOW CREATE TABLE ".table($S),1);$I=preg_replace('~(?<=^CREATE TABLE )`(?:[^`]|``)+`~',addcslashes(table($S),'\\$'),$I);if(!$La)$I=preg_replace('~(\n\)[^\n]*?) AUTO_INCREMENT=\d+~','\1',$I);return$I;}function
truncate_sql($S){return"TRUNCATE ".table($S);}function
use_sql($vc,$Am=""){$B=idf_escape($vc);$I="";if(preg_match('~CREATE~',$Am)&&($i=get_val("SHOW CREATE DATABASE $B",1))){set_utf8mb4($i);if($Am=="DROP+CREATE")$I="DROP DATABASE IF EXISTS $B;\n";$I
.="$i;\n";}return$I."USE $B";}function
trigger_sql($S){$I="";foreach(get_rows("SHOW TRIGGERS LIKE ".q(addcslashes($S,"%_\\")),null,"-- ")as$J){list($J["Event"],$J["Of"])=trigger_event($J);$I
.="\n".create_trigger(" ON ".table($J["Table"]),$J+["Type"=>"FOR EACH ROW"]).";\n";}return$I;}function
show_variables(){return
get_rows("SHOW VARIABLES");}function
show_status(){return
get_rows("SHOW STATUS");}function
process_list(){return
get_rows("SHOW FULL PROCESSLIST");}function
convert_field(array$n){return
driver()->convertColumn(idf_escape($n["field"]),$n);}function
unconvert_field(array$n,$I){if(preg_match("~binary~",$n["type"]))$I="UNHEX($I)";if($n["type"]=="bit")$I="CONVERT(b$I, UNSIGNED)";if($n["type"]=="vector")$I=(connection()->flavor=='maria'?"VEC_FromText":"STRING_TO_VECTOR")."($I)";if(preg_match("~geom|point|linestring|polygon~",$n["type"])){$sm=+$n["srid"];if(preg_match("~^'SRID=(\\d+);(.*)~is",$I,$A)){$sm=$A[1];$I="'$A[2]";}$I=(min_version(8)?"ST_":"")."GeomFromText($I, $sm)";}return$I;}function
support($Yd){return
preg_match('~^(comment|columns|copy|database|drop_col|dump|event|indexes|kill|privileges|move_col|procedure|processlist|routine|sql|status|table|trigger|variables|view'.(min_version(8)?'|descidx':'').(min_version('8.0.16','10.2.1')?'|check':'').(min_version(8,99)?'|fast_status':'').(min_version(99,'11.8')?'|routine_default':'').')$~',$Yd);}function
kill_process($t){return
queries("KILL ".number($t));}function
max_connections(){return
get_val("SELECT @@max_connections");}function
types($Td=false){return[];}function
type_values($t){return"";}function
type_definition($t){return["kind"=>"","definition"=>""];}function
schemas(){return[];}function
get_schema(){return"";}function
set_schema($L,$h=null){return
true;}function
schema_comment($L){return"";}function
set_schema_comment($L,$f){return
true;}}define('Adminer\JUSH',Driver::$jush);define('Adminer\SERVER',"".$_GET[DRIVER]);define('Adminer\DB',"$_GET[db]");define('Adminer\ME',preg_replace('~\?.*~','',relative_uri()).'?'.(sid()?SID.'&':'').($_GET["ext"]?"ext=".url_escape($_GET["ext"]).'&':'').(isset($_GET[DRIVER])?DRIVER."=".url_escape(SERVER).'&':'').(isset($_GET["username"])?"username=".url_escape($_GET["username"]).'&':'').(isset($_GET["db"])?'db='.url_escape(DB).'&'.(isset($_GET["ns"])?"ns=".url_escape($_GET["ns"])."&":""):''));if(isset($_GET["manifest"])){header("Content-Type: application/manifest+json; charset=utf-8");header("Cache-Control: no-cache");echo
json_encode(adminer()->manifest(),JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE);exit;}function
page_header($pn,$m="",$bb=[],$qn="",$ki=false,$Yc=""){if($ki){header("HTTP/1.1 404 Not Found");$m=($m?:'Not found.');}page_headers();if(is_ajax()&&$m){page_messages($m);exit;}if(!ob_get_level())ob_start('ob_gzhandler',4096);$rn=$pn.($qn!=""?": $qn":"");$sn=strip_tags($rn.(SERVER!=""&&SERVER!="localhost"?h(" - ".SERVER):"")." - ".adminer()->name());echo'<!DOCTYPE html>
<html lang=\'en\' dir=\'ltr\' class=\'ltr nojs\'>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<meta name="robots" content="noindex">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>',$sn,'</title>
<link rel="stylesheet" href="',h(preg_replace("~\\?.*~","",ME)."?file=default.css&version=6.3.4+9b21a14c"),'">
';$nc=adminer()->css();if(is_int(key($nc)))$nc=array_fill_keys($nc,'light');$af=in_array('light',$nc)||in_array('',$nc);$Xe=in_array('dark',$nc)||in_array('',$nc);$rc=($af?($Xe?null:false):($Xe?:null));$ph=" media='(prefers-color-scheme: dark)'";if($rc!==false)echo"<link rel='stylesheet'".($rc?"":$ph)." href='".h(preg_replace("~\\?.*~","",ME)."?file=dark.css&version=6.3.4+9b21a14c")."'>\n";echo"<meta name='color-scheme' content='".($rc===null?"light dark":($rc?"dark":"light"))."'>\n",script_src(preg_replace("~\\?.*~","",ME)."?file=functions.js&version=6.3.4+9b21a14c");if(adminer()->head($rc))echo"<link rel='icon' href='data:image/gif;base64,"."R0lGODlhEAAQAJEAAAQCBPz+/PwCBAROZCH5BAEAAAAALAAAAAAQABAAAAI2hI+pGO1rmghihiUdvUBnZ3XBQA7f05mOak1RWXrNq5nQWHMKvuoJ37BhVEEfYxQzHjWQ5qIAADs='>\n","<link rel='apple-touch-icon' href='".h(preg_replace("~\\?.*~","",ME)."?file=logo.svg&version=6.3.4+9b21a14c")."'>\n";if(adminer()->manifest())echo"<link rel='manifest' href='".h(preg_replace('~\?.*~','',ME)."?manifest=")."' crossorigin='use-credentials'>\n";foreach($nc
as$ho=>$Eh){$c=($Eh=='dark'&&!$rc?$ph:($Eh=='light'&&$Xe?" media='(prefers-color-scheme: light)'":""));echo"<link rel='stylesheet'$c href='".h($ho)."'>\n";}echo"\n<body class='";adminer()->bodyClass();echo"'>\n",script((isset($_COOKIE["adminer_version"])||!adminer()->verifyVersion()?"":"onload = partial(verifyVersion, '".VERSION."');\n")."
const offlineMessage = '".js_escape('You are offline.')."';
const numberFormat = '".js_escape('#,##0')."';
const numberDigits = '".js_escape('0123456789')."';
const urlSeparators = '".js_escape(ini_get("arg_separator.input"))."';"),"<div id='help' class='jush-".JUSH." jsonly hidden'".on('mouseover','helpKeep').on('mouseout','helpMouseout')."></div>\n",($bb!==null?"<div aria-owns='breadcrumb jump-form'></div>\n":""),"<div id='content' role='main'>\n","<span id='menuopen' class='jsonly'".on('click','menuToggle')."><button title='".'Menu'."' class='icon icon-move' aria-expanded='false'></button></span>\n";if($bb!==null){$mg=(class_exists('Adminer\Db')&&connection());$_=substr(preg_replace('~\b(username|db|ns)=[^&]*&~','',ME),0,-1);echo'<p id="breadcrumb" role="navigation">'.($mg?jump_input():'').'<a href="'.h($_?:".").'">'.get_driver(DRIVER).'</a> » ';$_=substr(preg_replace('~&(db|ns)=[^&]*~','',ME),0,-1);$N=adminer()->serverName(SERVER);$N=($N!=""?$N:'Server');if($bb===false)echo"$N\n";else{echo"<a href='".h($_.(DB!=""&&support("single_db")?"&db=":""))."' accesskey='1' title='Alt+Shift+1'>$N</a> » ";$ul="";if(is_string($bb)){$ul=$bb;$bb=[];}if($_GET["ns"]!=""||(DB!=""&&is_array($bb))){$xc="$_&db=".url_escape(DB).(support("scheme")?"&ns=":"").(support("single_table")?"&select=":"");echo'<a href="'.h($xc.($_GET["ns"]==""?$ul:"")).'">'.h(DB).'</a> » ';}if(is_array($bb)){if($_GET["ns"]!="")echo'<a href="'.h(substr(ME,0,-1).$ul).'">'.h($_GET["ns"]).'</a> » ';foreach($bb
as$x=>$X){$Jc=(is_array($X)?$X[1]:h($X));if($Jc!="")echo"<a href='".h(ME."$x=").url_escape(is_array($X)?$X[0]:$X)."'>$Jc</a> » ";}}echo"$pn\n";}if($mg){echo"<form id='jump-form'>\n";hidden_fields_get();echo(DB!=""?input_hidden("db",DB):""),(isset($_GET["ns"])?input_hidden("ns",$_GET["ns"]):""),"</form>\n",script("jumpSetup();");}}echo"<h2 id='title'>$rn$Yc</h2>\n","<div id='ajaxstatus' role='status' class='jsonly'></div>\n";restart_session();page_messages($m);adminer()->serviceWorker();$j=&get_session("dbs");if(DB!=""&&$j&&!in_array(DB,$j,true))$j=null;stop_session();define('Adminer\PAGE_HEADER',1);ob_flush();flush();if($ki){page_footer($ki===true?"":$ki);exit;}}function
service_worker(){$Kk=has_passwords();$Db=($Kk?"navigator.serviceWorker.register('".js_escape(preg_replace('~\?.*~','',ME)."?file=worker.js&version=6.3.4+9b21a14c")."', {scope: location.pathname}).catch(() => {});":"navigator.serviceWorker.getRegistration().then(registration => registration && registration.unregister());
	caches.keys().then(keys => keys.forEach(key => key.startsWith('adminer-') && caches.delete(key)));");echo
script("if (navigator.serviceWorker) {\n\t$Db\n}");}function
has_passwords(){foreach((array)$_SESSION["pwds"]as$Rl){foreach($Rl
as$ro){foreach($ro
as$E){if($E!==null)return
true;}}}return
false;}function
page_headers(){header("Content-Type: text/html; charset=utf-8");header("Cache-Control: no-cache");header("X-Frame-Options: deny");header("X-XSS-Protection: 0");header("X-Content-Type-Options: nosniff");header("Referrer-Policy: origin-when-cross-origin");foreach(adminer()->csp(csp())as$mc){$ff=[];foreach($mc
as$x=>$X)$ff[]="$x $X";header("Content-Security-Policy: ".implode("; ",$ff));}adminer()->headers();}function
csp(){return[["script-src"=>"'self' 'unsafe-inline' 'nonce-".get_nonce()."' 'strict-dynamic'","connect-src"=>"'self' https://www.adminer.org","frame-src"=>"https://www.adminer.org","object-src"=>"'none'","base-uri"=>"'none'","form-action"=>"'self'",],];}function
design_checksums(){$no=[];foreach(array_keys(adminer()->css())as$ho)$no[preg_replace('~\?.*~','',$ho)]=true;$I=[];foreach(["adminer.css","adminer-dark.css"]as$p){if($no[$p]&&file_exists($p)){preg_match('~^/\* Adminer design ([-\w]+) \*/~',file_get_contents($p),$A);$I[$p]=[(string)$A[1],Plugins::checksum($p)];}}return$I;}function
official_design_checksums(){return['adminer-dark/adminer-dark.css'=>'a26bcd7b','brade/adminer.css'=>'be4161f0','bueltge/adminer.css'=>'1a8f00b4','cpanel/adminer.css'=>'59ce604e','dracula/adminer-dark.css'=>'cfaf61dd','esterka/adminer.css'=>'1f805f36','flat/adminer.css'=>'49a61af9','galkaev/adminer-dark.css'=>'16c46f94','haeckel/adminer.css'=>'147a3565','hever/adminer.css'=>'c9d1d11c','konya/adminer.css'=>'2b409696','lavender-light/adminer.css'=>'bf03f5d7','lucas-sandery/adminer.css'=>'6596353','mancave/adminer-dark.css'=>'d9169f12','mvt/adminer.css'=>'ebd3afdc','nette/adminer.css'=>'a8babfc5','ng9/adminer.css'=>'488583cf','nicu/adminer.css'=>'bded6cdf','pappu687/adminer.css'=>'b58d128c','paranoiq/adminer.css'=>'64d27e5','pepa-linha/adminer.css'=>'baf25f0','pokorny/adminer.css'=>'ee9eea6d','price/adminer.css'=>'81be9a85','rmsoft/adminer.css'=>'6cd4a237','rmsoft_blue-dark/adminer.css'=>'32102a8','rmsoft_blue/adminer.css'=>'7d8d5b18','win98/adminer.css'=>'d20077a7',];}function
version_iframe(){return(isset($_COOKIE["adminer_version"])||!adminer()->verifyVersion()?"":"<noscript><iframe sandbox src='https://www.adminer.org/version/?current=".VERSION."&amp;noscript=1'></iframe></noscript>");}function
get_nonce(){static$ji;if(!$ji)$ji=base64_encode(rand_string());return$ji;}function
page_messages($m){$go=preg_replace('~^[^?]*~','',$_SERVER["REQUEST_URI"]);$wh=idx($_SESSION["messages"],$go);if($wh){echo"<div class='message'>".implode("</div>\n<div class='message'>",$wh)."</div>".script("messagesPrint();");unset($_SESSION["messages"][$go]);}if($m)echo"<div class='error'>$m</div>\n";if(adminer()->error)echo"<div class='error'>".adminer()->error."</div>\n";}function
page_footer($Dh=""){echo"</div>\n\n<div id='foot' class='foot'>\n<div id='menu' role='navigation' aria-label='".'Menu'."'>\n";adminer()->navigation($Dh);echo"</div>\n";if($Dh!="auth")echo'<form method="post">
<p class="logout">
<span title="Username">',h($_GET["username"])."\n",'</span>
<input type=\'submit\' name=\'logout\' value=\'Logout\' id=\'logout\'>
',adminer()->donation()."\n",input_token(),'</form>
';echo"</div>\n\n",script("setupSubmitHighlight(document);");}function
int32($Nh){while($Nh>=2147483648)$Nh-=4294967296;while($Nh<=-2147483649)$Nh+=4294967296;return(int)$Nh;}function
long2str(array$so,$Eo){$kl='';foreach($so
as$X)$kl
.=pack('V',$X);if($Eo)return
substr($kl,0,end($so));return$kl;}function
str2long($kl,$Eo){$so=array_values(unpack('V*',str_pad($kl,4*ceil(strlen($kl)/4),"\0")));if($Eo)$so[]=strlen($kl);return$so;}function
xxtea_mx($Qo,$Po,$Dm,$og){return
int32((($Qo>>5&0x7FFFFFF)^$Po<<2)+(($Po>>3&0x1FFFFFFF)^$Qo<<4))^int32(($Dm^$Po)+($og^$Qo));}function
encrypt_string($ym,$x){if($ym=="")return"";$x=array_values(unpack("V*",pack("H*",md5($x))));$so=str2long($ym,true);$Nh=count($so)-1;$Qo=$so[$Nh];$Po=$so[0];$pk=floor(6+52/($Nh+1));$Dm=0;while($pk-->0){$Dm=int32($Dm+0x9E3779B9);$jd=$Dm>>2&3;for($mj=0;$mj<$Nh;$mj++){$Po=$so[$mj+1];$Mh=xxtea_mx($Qo,$Po,$Dm,$x[$mj&3^$jd]);$Qo=int32($so[$mj]+$Mh);$so[$mj]=$Qo;}$Po=$so[0];$Mh=xxtea_mx($Qo,$Po,$Dm,$x[$mj&3^$jd]);$Qo=int32($so[$Nh]+$Mh);$so[$Nh]=$Qo;}return
long2str($so,false);}function
decrypt_string($ym,$x){if($ym=="")return"";if(!$x)return
false;$x=array_values(unpack("V*",pack("H*",md5($x))));$so=str2long($ym,false);$Nh=count($so)-1;$Qo=$so[$Nh];$Po=$so[0];$pk=floor(6+52/($Nh+1));$Dm=int32($pk*0x9E3779B9);while($Dm){$jd=$Dm>>2&3;for($mj=$Nh;$mj>0;$mj--){$Qo=$so[$mj-1];$Mh=xxtea_mx($Qo,$Po,$Dm,$x[$mj&3^$jd]);$Po=int32($so[$mj]-$Mh);$so[$mj]=$Po;}$Qo=$so[$Nh];$Mh=xxtea_mx($Qo,$Po,$Dm,$x[$mj&3^$jd]);$Po=int32($so[0]-$Mh);$so[0]=$Po;$Dm=int32($Dm-0x9E3779B9);}return
long2str($so,true);}$Lj=[];if($_COOKIE["adminer_permanent"]){foreach(explode(" ",$_COOKIE["adminer_permanent"])as$X){list($x)=explode(":",$X);$Lj[$x]=$X;}}function
add_invalid_login(){$Ta=get_temp_dir()."/adminer-invalid";foreach(glob("$Ta*")?:[$Ta]as$p){$ze=file_open_lock($p);if($ze)break;}if(!$ze)$ze=file_open_lock("$Ta-".rand_string());if(!$ze)return;$ag=json_decode(stream_get_contents($ze),true);$mn=time();if($ag){foreach($ag
as$bg=>$X){if($X[0]<$mn)unset($ag[$bg]);}}$Yf=&$ag[adminer()->bruteForceKey()];if(!$Yf)$Yf=[$mn+30*60,0];$Yf[1]++;file_write_unlock($ze,json_encode($ag));}function
check_invalid_login(array&$Lj){$ag=[];foreach(glob(get_temp_dir()."/adminer-invalid*")as$p){$ze=file_open_lock($p);if($ze){$ag=json_decode(stream_get_contents($ze),true);file_unlock($ze);break;}}$x=adminer()->bruteForceKey();$Yf=idx($ag,$x,[]);$ii=($Yf[1]>29?$Yf[0]-time():0);if($ii>0){$m=lang_format(['Too many unsuccessful logins, try again in %d minute.','Too many unsuccessful logins, try again in %d minutes.'],ceil($ii/60));if($_SERVER["HTTP_X_FORWARDED_FOR"]!=""&&$x==$_SERVER["REMOTE_ADDR"])$m
.='<br>'.sprintf('Use the %s <a%s>plugin</a> if Adminer runs behind a reverse proxy.','<b>login-reverse-proxy</b>'," href='https://www.adminer.org/plugins/?version=".VERSION."'".target_blank());auth_error($m,$Lj,false);}}function
password_required(){static$I;if($I===null){$I=(bool)get_session("password_required");if(!$I){$lc=adminer()->credentials();$I=!is_object(Driver::connect($lc[0],$lc[1],""));if($I)set_session("password_required",true);}}return$I;}function
require_password_link($E){$Ih="<a href='https://www.adminer.org/password/'".target_blank().">".'More options'."</a>";if(!function_exists('password_hash'))return" $Ih";$Oj=($E!==null?$E:base64_encode(substr(hex2bin(rand_string()),0,12)));$ef=password_hash($Oj,PASSWORD_DEFAULT);$p="adminer-plugins.php";$Nd=file_exists("adminer-plugins.php");if($Nd)$Wf=($E!==null?sprintf('Add this line to %s to require the entered password:',"<b>$p</b>"):sprintf('Add this line to %s to require the password %s:',"<b>$p</b>","<b>$Oj</b>"));else{$p="<button name='password_less' value='".h($ef)."' class='link'>$p</button>";$Wf=($E!==null?sprintf('Save %s next to Adminer to require the entered password:',$p):sprintf('Save %s next to Adminer to require the password %s:',$p,"<b>$Oj</b>"));}$Og="\t<a>new</a> Adminer\\Password(<span class='jush-apo'>'".h($ef)."'</span>),";$I="<p>$Wf
<pre><code class='jush'>".($Nd?$Og:"&lt;?php\n<a>return</a> <a>array</a>(\n$Og\n);")."</code></pre>
<p>$Ih
";return" <a href='#password-less' class='toggle'>".'Require a password.'."</a>
<div id='password-less' class='hidden'>".($Nd?$I:"<form method='post'>\n".$I.input_token()."</form>")."</div>";}if(preg_match('~^[-\w$./]+$~',$_POST["password_less"])&&verify_token()){header("Content-Type: application/octet-stream");header("Content-Disposition: attachment; filename=adminer-plugins.php");echo"<?php\nreturn array(\n\tnew Adminer\\Password('$_POST[password_less]'),\n);\n";exit;}$Ka=$_POST["auth"];if($Ka&&(!adminer()->verifyLoginToken()||verify_token())){session_regenerate_id();$_o=$Ka["driver"];$N=$Ka["server"];$W=$Ka["username"];$E=(string)$Ka["password"];$k=$Ka["db"];set_password($_o,$N,$W,$E);$_SESSION["db"][$_o][$N][$W][$k]=true;if($Ka["permanent"]){$x=implode("-",array_map('base64_encode',[$_o,$N,$W,$k]));$hk=adminer()->permanentLogin(true);$Lj[$x]="$x:".base64_encode($hk?encrypt_string($E,$hk):"");cookie("adminer_permanent",implode(" ",$Lj));}if(!array_diff(array_keys($_POST),["auth","token"])||$_o!=DRIVER||$N!=SERVER||$W!==$_GET["username"]||$k!=DB)redirect(auth_url($_o,$N,$W,$k));}elseif($_POST["logout"]&&(!$_SESSION["token"]||verify_token())){Driver::disconnect();foreach(["pwds","db","dbs","queries"]as$x)set_session($x,null);unset_permanent($Lj);redirect(substr(preg_replace('~\b(username|db|ns)=[^&]*&~','',ME),0,-1),'Logout successful.'.' '.sprintf('Thanks for using Adminer. Consider <a%s>donating</a>.'," href='https://www.adminer.org/donation/'".target_blank()));}elseif($Lj&&!$_SESSION["pwds"]){session_regenerate_id();$hk=adminer()->permanentLogin();foreach($Lj
as$x=>$X){list(,$zb)=explode(":",$X);list($_o,$N,$W,$k)=array_map('base64_decode',explode("-",$x));set_password($_o,$N,$W,decrypt_string(base64_decode($zb),$hk));$_SESSION["db"][$_o][$N][$W][$k]=true;}}function
unset_permanent(array&$Lj){foreach($Lj
as$x=>$X){list($_o,$N,$W,$k)=array_map('base64_decode',explode("-",$x));if($_o==DRIVER&&$N==SERVER&&$W==$_GET["username"]&&$k==DB)unset($Lj[$x]);}cookie("adminer_permanent",implode(" ",$Lj));}function
auth_error($m,array&$Lj,$Zf=true){$Sl=session_name();if(isset($_GET["username"])){header("HTTP/1.1 403 Forbidden");if(($_COOKIE[$Sl]||$_GET[$Sl])&&!$_SESSION["token"])$m='Session expired. Please log in again.';elseif($Zf&&($E=get_password())!==null){restart_session();add_invalid_login();if($E===false)$m
.=($m?'<br>':'').sprintf('Master password expired. <a href="https://www.adminer.org/en/extension/"%s>Implement</a> the %s method to make it permanent.',target_blank(),'<code>permanentLogin()</code>');set_password(DRIVER,SERVER,$_GET["username"],null);unset_permanent($Lj);}}if(!$_COOKIE[$Sl]&&$_GET[$Sl]&&ini_bool("session.use_only_cookies"))$m='Session support must be enabled.';$rj=session_get_cookie_params();cookie("adminer_key",($_COOKIE["adminer_key"]?:rand_string()),$rj["lifetime"]);if(!is_string($_SESSION["token"]))$_SESSION["token"]=rand_string();page_header('Login',$m,null);echo"<form method='post'>\n","<div>";if($_SERVER["HTTP_SEC_FETCH_SITE"]=="same-origin"&&hidden_fields($_POST,["auth","token"]))echo"<p class='message'>".'The action will be performed after successful login with the same credentials.'."\n";echo
input_token(),"</div>\n";adminer()->loginForm();echo"</form>\n";page_footer("auth");exit;}if(isset($_GET["username"])&&!class_exists('Adminer\Db')){unset($_SESSION["pwds"][DRIVER]);unset_permanent($Lj);page_header('No extension',sprintf('None of the supported PHP extensions (%s) are available.',implode(", ",Driver::$extensions)),false);page_footer("auth");exit;}$g='';if(isset($_GET["username"])&&is_string(get_password())){check_invalid_login($Lj);$lc=adminer()->credentials();$g=Driver::connect($lc[0],$lc[1],$lc[2]);if(is_object($g)){Db::$instance=$g;Driver::$instance=new
Driver($g);if($g->flavor)save_settings(["vendor-".DRIVER."-".SERVER=>get_driver(DRIVER)]);}}$Vg=null;if(!is_object($g)||($Vg=adminer()->login($_GET["username"],get_password()))!==true){$m=(is_string($g)?nl_br(h($g)):(is_string($Vg)?$Vg:'Invalid credentials.')).(preg_match('~^ | $~',get_password())?'<br>'.'There is a space in the entered password, which might be the cause.':'');auth_error($m,$Lj);}if($_POST["logout"]&&$_SESSION["token"]&&!verify_token()){page_header('Logout','Invalid CSRF token. Submit the form again.');page_footer("db");exit;}if(!is_string($_SESSION["token"]))$_SESSION["token"]=rand_string();stop_session(true);$m='';if($_POST){if(!verify_token()){header("HTTP/1.1 403 Forbidden");$m='Invalid CSRF token. Submit the form again.'.' '.'If you did not send this request from Adminer, close this page.';}}elseif($_SERVER["REQUEST_METHOD"]=="POST"){header("HTTP/1.1 413 Content Too Large");$m=sprintf('The POST data is too large. Reduce the data or increase the %s configuration directive.',"<b>post_max_size</b>");if(isset($_GET["sql"]))$m
.=' '.'You can upload a large SQL file via FTP and import it from the server.';}function
print_select_result($H,$h=null,array$Yi=[],&$z=0,&$kd=false){$Qg=[];$w=[];$e=[];$U=[];$ek=[];$od=[];$Qn=[];$I=[];$Fh=$kd;$kd=false;for($s=0;(!$z||$s<$z)&&is_array($J=$H->fetch_row());$s++){if(!$s){echo"<div class='scrollable'>\n","<table class='nowrap odds'".($Fh?on('click','tableClick').on('dblclick','tableClick').on('keydown','editingKeydown'):"").">\n","<thead><tr>";for($kg=0;$kg<count($J);$kg++){$n=$H->fetch_field();$B=$n->name;$S=(isset($n->table)?$n->table:"");$Xi=(isset($n->orgtable)?$n->orgtable:"");$Wi=(isset($n->orgname)?$n->orgname:$B);$Pn=driver()->typeName($n);if($Yi&&JUSH=="sql")$Qg[$kg]=($B=="table"?"table=":($B=="possible_keys"?"indexes=":null));elseif($Xi!=""){$ua=($S!=""?$S:$Xi);if($S!="")$I[$S]=$Xi;if(!isset($w[$ua])){if(!isset($ek[$Xi])){$ek[$Xi]=[];foreach(indexes($Xi,$h)as$v){if($v["type"]=="PRIMARY"){$ek[$Xi]=array_flip($v["columns"]);break;}}}$U[$ua]=$Xi;$w[$ua]=$ek[$Xi];$e[$ua]=$ek[$Xi];}if(isset($e[$ua][$Wi])){unset($e[$ua][$Wi]);$w[$ua][$Wi]=$kg;$Qg[$kg]=$ua;}elseif($Fh&&isset($n->orgname)&&$n->db==DB&&!is_blob(["type"=>$Pn]))$od[$kg]=[$ua,$Wi,preg_match('~text|json|lob~',$Pn)];}$Qn[$kg]=$Pn;echo"<th title='".h(trim(($Xi!=""?"$Xi.$Wi":($n->name!=$Wi?$Wi:""))." ".$Pn))."'>".h($B).($Yi?doc_link(['sql'=>"explain-output.html#explain_".strtolower($B),'mariadb'=>"explain/#the-columns-in-explain-select",]):"");}foreach($od
as$kg=>$kb){if($e[$kb[0]])unset($od[$kg]);}echo"<tbody>\n";}$yf=[];foreach($w
as$ua=>$v){if($v&&!$e[$ua]){$u="";foreach($v
as$Eb=>$kg){if($J[$kg]===null){$u=null;break;}$u
.="&where[".url_escape(bracket_escape($Eb))."]=".url_escape($J[$kg]);}$yf[$ua]=$u;}}echo"<tr>";foreach($J
as$x=>$X){$_="";if(isset($Qg[$x])){if($Yi&&JUSH=="sql"){$S=$J[array_search("table=",$Qg)];$_=ME.$Qg[$x].url_escape($Yi[$S]!=""?$Yi[$S]:$S);}elseif(idx($yf,$Qg[$x])!==null)$_=ME."edit=".url_escape($U[$Qg[$x]]).$yf[$Qg[$x]];}$sf=select_value($X,$_,['type'=>(preg_match('~binary~',$Qn[$x])?'blob':$Qn[$x])],null);$c="";$kb=idx($od,$x);if($kb&&idx($yf,$kb[0])!==null&&is_utf8($X)){$kd=true;$c=" data-name='".h("val[".bracket_escape($U[$kb[0]])."][".bracket_escape(substr($yf[$kb[0]],1))."][".bracket_escape($kb[1])."]")."' data-text='".($kb[2]?1:0)."'".(html_entity_decode(strip_tags($sf),ENT_QUOTES,"UTF-8")!==$X?" data-value='".h($X)."'":"");}echo"<td".(preg_match(number_type(),$Qn[$x])?" class='number'":"")."$c>$sf";}}$z=$s;echo($s?"</table>\n</div>":"<p class='message'>".'No rows.')."\n";return$I;}function
textarea($B,$Y,$K=10,$Ib=80,$ng=JUSH,$Bd=0,$_g=""){echo"<textarea name='".h($B)."' rows='$K' cols='$Ib' class='sqlarea jush-".h($ng)."' spellcheck='false' wrap='off'".($Bd?" data-error-line='$Bd'":"").($_g?" aria-labelledby='$_g'":"").">\n";if(is_array($Y)){foreach($Y
as$X)echo
h($X[0])."\n\n\n";}else
echo
h($Y);echo"</textarea>";}function
select_input($c,array$Ri,$Y="",$Mj=""){if($Ri&&$Y!=""&&!isset($Ri[$Y]))$Ri=[$Y=>$Y]+$Ri;$bn=($Ri?"select":"input");return"<$bn$c".($Ri?"><option value=''>$Mj".optionlist($Ri,$Y,true)."</select>":" size='10' value='".h($Y)."' placeholder='$Mj'>");}function
json_row($x,$X=null,$Fd=true){static$le=true;if($le)echo"{";if($x!=""){echo($le?"":",")."\n\t\"".addcslashes($x,"\r\n\t\"\\/").'": '.($X!==null?($Fd?'"'.addcslashes($X,"\r\n\"\\/").'"':$X):'null');$le=false;}else{echo"\n}\n";$le=true;}}function
flat_collations(){$Hb=collations();return(is_array(reset($Hb))?call_user_func_array('array_merge',array_values($Hb)):$Hb);}function
edit_type($x,array$n,array$Hb,array$ve=[],array$Vd=[]){$V=(string)$n["type"];echo"<td><select name='".h($x)."[type]' class='type' aria-labelledby='label-type'".on_help_value().">";if($V&&!array_key_exists($V,driver()->types())&&!isset($ve[$V])&&!in_array($V,$Vd))$Vd[]=$V;$zm=driver()->structuredTypes();if($ve)$zm['Foreign keys']=$ve;echo
optionlist(array_merge($Vd,$zm),$V),"</select><td>","<input name='".h($x)."[length]' value='".h($n["length"])."' size='3'".(!$n["length"]&&preg_match('~var(char|binary)$~',$V)?" class='required'":"")." aria-labelledby='label-length'>","<td class='options'>",($Hb?"<input list='collations' name='".h($x)."[collation]'".option_types($V,'('.text_type().')$')." value='".h($n["collation"])."' placeholder='(".'collation'.")'>":''),(driver()->unsigned?"<select name='".h($x)."[unsigned]'".option_types($V,'^$|'.number_type()).'><option>'.optionlist(driver()->unsigned,$n["unsigned"]).'</select>':''),(isset($n['on_update'])?"<select name='".h($x)."[on_update]'".option_types($V,'timestamp|datetime').'>'.optionlist([""=>"(".'ON UPDATE'.")","CURRENT_TIMESTAMP"],(preg_match('~^CURRENT_TIMESTAMP~i',$n["on_update"])?"CURRENT_TIMESTAMP":$n["on_update"])).'</select>':''),($ve?"<select name='".h($x)."[on_delete]'".option_types($V,'`')."><option value=''>(".'ON DELETE'.")".optionlist(explode("|",driver()->onActions),$n["on_delete"])."</select>":"");}function
option_types($V,$Qn){return" data-types='".h($Qn)."'".(preg_match("~$Qn~",$V)?"":" class='hidden'");}function
process_length($y){if(JUSH=="mssql"&&preg_match('~^\s*\(?\s*max\s*\)?\s*$~i',$y))return"(max)";if(JUSH=="oracle"&&preg_match('~^\s*\(?\s*(\d+)\s+(CHAR|BYTE)\s*\)?\s*$~i',$y,$A))return"($A[1] ".strtoupper($A[2]).")";if(JUSH=="oracle"&&preg_match('~^\s*\(?\s*\*\s*,\s*(-?\d+)\s*\)?\s*$~',$y,$A))return"(*,$A[1])";$zd=driver()->enumLength;return(preg_match("~^\\s*\\(?\\s*$zd(?:\\s*,\\s*$zd)*+\\s*\\)?\\s*\$~",$y)&&preg_match_all("~$zd~",$y,$ah)?"(".implode(",",$ah[0]).")":preg_replace('~^[0-9].*~','(\0)',preg_replace('~[^-0-9,+()[\]]~','',$y)));}function
process_in($X){$X=preg_replace('~^\s*\(\s*(.*?)\s*\)\s*$~s','\1',$X);$zk="'(?:[^']|'')*+'";$jg=(preg_match("~^\\s*$zk(?:\\s*,\\s*$zk)*+\\s*\$~",$X)&&preg_match_all("~$zk~",$X,$ah)?array_map('Adminer\idf_unescape',$ah[0]):array_map('trim',explode(",",$X)));return"(".implode(", ",array_map('Adminer\q',$jg)).")";}function
process_between($X){$zk="('(?:[^']|'')*+')";$Ak=(preg_match("~^\\s*$zk\\s+AND\\s+$zk\\s*\$~i",$X,$A)?[idf_unescape($A[1]),idf_unescape($A[2])]:preg_split('~\s+AND\s+~i',trim($X)));return(count($Ak)==2?q($Ak[0])." AND ".q($Ak[1]):"NULL AND NULL");}function
process_type(array$n,$Fb="COLLATE"){return" ".(is_user_type($n["type"])?idf_escape($n["type"]):$n["type"]).process_length($n["length"]).(preg_match(number_type(),$n["type"])&&in_array($n["unsigned"],driver()->unsigned)?" $n[unsigned]":"").(preg_match('~'.text_type().'~',$n["type"])&&$n["collation"]?" $Fb ".(JUSH=="mssql"&&preg_match('~^\w+$~',$n["collation"])?$n["collation"]:q($n["collation"])):"");}function
process_field(array$n,array$Mn){return[idf_escape(trim($n["field"])),process_type($Mn),($n["null"]?" NULL":" NOT NULL"),default_value($n),(preg_match('~timestamp|datetime~',$n["type"])&&$n["on_update"]?" ON UPDATE $n[on_update]".process_length($n["length"]):(preg_match('~'.geometry_type().'~',$n["type"])&&$n["srid"]!=""?" SRID ".number($n["srid"]):"")),(support("comment")&&$n["comment"]!=""?" COMMENT ".q($n["comment"]):""),($n["auto_increment"]?auto_increment():null),];}function
default_value(array$n){if($n["default"]===null)return"";$l=str_replace("\r","",$n["default"]);$Ie=$n["generated"];$R=!preg_match('~]$~',$n["length"])&&(preg_match('~char|binary|text|clob|json|enum|set|String~',$n["type"])||driver()->enumLength($n));$sj=(JUSH=="sqlite"||(JUSH=="sql"&&$n["default_sql"]&&!preg_match("~^(current_timestamp(\\(\\d*\\))?|[bx]'[\\da-f]*')$~i",$l)));return(in_array($Ie,driver()->generated)?(JUSH=="mssql"?" AS ($l)".($Ie=="VIRTUAL"?"":" $Ie"):" GENERATED ALWAYS AS ($l) $Ie"):(preg_match('~^GENERATED ~i',$l)?" $l":" DEFAULT ".(!$n["default_sql"]&&($R||preg_match('~^(?![a-z])~i',$l))?(JUSH=="sql"&&preg_match('~text|json~',$n["type"])?"(".q($l).")":q($l)):($sj?"($l)":$l))));}function
edit_fields(array$o,array$Hb,$V="TABLE",array$ve=[]){$o=array_values($o);$Bc=(($_POST?$_POST["defaults"]:get_setting("defaults"))?"":" class='hidden'");$Nb=(($_POST?$_POST["comments"]:get_setting("comments"))?"":" class='hidden'");echo"<thead><tr>\n",($V=="PROCEDURE"?"<td>":""),"<th id='label-name'>".($V=="TABLE"?'Column name':'Parameter name'),"<th id='label-type'>".'Type'."<textarea id='enum-edit' rows='4' cols='12' wrap='off' hidden></textarea>".script("qs('#enum-edit').onblur = editingLengthBlur;"),"<th id='label-length'>".'Length',"<th>".'Options';if($V!="TABLE"&&support("routine_default"))echo"<th id='label-default'>".'Default value';if($V=="TABLE")echo"<th id='label-null'>NULL\n","<th><input type='radio' name='auto_increment_col' value=''><abbr id='label-ai' title='".'Auto Increment'."'>A_I</abbr>",doc_link(['sql'=>"example-auto-increment.html",'mariadb'=>"auto_increment/",'sqlite'=>"autoinc.html",'pgsql'=>"datatype-numeric.html#DATATYPE-SERIAL",'cockroach'=>"serial",'mssql'=>"t-sql/statements/create-table-transact-sql-identity-property",]),"<th id='label-default'$Bc>".'Default value',(support("comment")?"<th id='label-comment'$Nb>".'Comment':"");$Dg=!support("move_col");echo"<td>".icon("plus","add[".($Dg?count($o):0)."]","+",'Add next',($Dg?on('click','editingAddLastRow'):"")),"<tbody".on('click','editingClick').on('input','editingInput').on('keydown','editingKeydown').">\n";foreach($o
as$s=>$n){$s++;$Zi=$n[($_POST?"orig":"field")];$Qc=(isset($_POST["add"][$s-1])||(isset($n["field"])&&!idx($_POST["drop_col"],$s)))&&(support("drop_col")||$Zi=="");echo"<tr".($Qc?"":" hidden").">\n",($V=="PROCEDURE"?"<td>".html_select("fields[$s][inout]",explode("|",driver()->inout),$n["inout"]):"")."<th>",(support("move_col")?icon("move","","↕",'Move')." ":"");if($Qc)echo"<input name='fields[$s][field]' value='".h($n["field"])."' data-maxlength='64' autocapitalize='off' aria-labelledby='label-name'".(isset($_POST["add"][$s-1])?" autofocus":"").">";echo
input_hidden("fields[$s][orig]",$Zi);edit_type("fields[$s]",$n,$Hb,$ve);if($V!="TABLE"&&support("routine_default"))echo"<td><input name='fields[$s][default]' value='".h($n["default"])."' aria-labelledby='label-default'>";if($V=="TABLE"){echo(JUSH=="sql"&&min_version(8,99)?"<input type='number' name='fields[$s][srid]'".option_types((string)$n["type"],geometry_type())." value='".h($n["srid"])."' min='0' placeholder='(SRID)' title='SRID'>":""),"<td><label class='block'>".checkbox("fields[$s][null]",1,$n["null"],"","","","label-null")."</label>","<td><label class='block'><input type='radio' name='auto_increment_col' value='$s'".($n["auto_increment"]?" checked":"")." aria-labelledby='label-ai'></label>","<td$Bc>".html_select("fields[$s][generated]",array_merge(["","DEFAULT","DEFAULT SQL"],driver()->generated),$n["generated"],"","label-default")." ";$c=" name='fields[$s][default]' aria-labelledby='label-default'";$Y=h($n["default"]);echo(preg_match('~\n~',$n["default"])?"<textarea$c rows='2' cols='30' style='vertical-align: bottom;'>\n$Y</textarea>":"<input$c value='$Y'>");if(support("comment")){$c=" name='fields[$s][comment]' data-maxlength='".(min_version(5.5)?1024:255)."' aria-labelledby='label-comment'";echo"<td$Nb>".adminer()->commentInput('COLUMN',$c,$n["comment"]);}}echo"<td>",(support("move_col")?icon("plus","add[$s]","+",'Add next')." ":""),($Zi==""||support("drop_col")?icon("cross","drop_col[$s]","x",'Remove'):"");}}function
process_fields(array&$o){if($_POST["add"]){$o=array_values($o);array_splice($o,key($_POST["add"]),0,[[]]);}return$_POST["add"]||$_POST["drop_col"];}function
drop_create($dd,$i,$fd,$hn,$hd,$Ug,$vh,$th,$uh,$Bi,$bi){if($_POST["drop"])query_redirect($dd,$Ug,$vh);elseif($Bi=="")query_redirect($i,$Ug,$uh);elseif(support("transaction_ddl")){driver()->begin();queries_redirect($Ug,$th,queries($dd)&&queries($i)&&driver()->commit());driver()->rollback();}elseif($Bi!=$bi){$kc=queries($i);queries_redirect($Ug,$th,$kc&&queries($dd));if($kc&&$fd)queries($fd);}else
queries_redirect($Ug,$th,queries($hn)&&queries($hd)&&queries($dd)&&queries($i));}function
create_trigger($Fi,array$J){$on=" $J[Timing] $J[Event]".(preg_match('~ OF~',$J["Event"])?" $J[Of]":"");return"CREATE TRIGGER ".idf_escape($J["Trigger"]).(JUSH=="mssql"?$Fi.$on:$on.$Fi).preg_replace('~[\s;]+$~',''," $J[Type]\n$J[Statement]").";";}function
q_dollar($R){$Hc='$$';while(strpos($R.$Hc,$Hc)!=strlen($R))$Hc='$_'.substr($Hc,1);return$Hc.$R.$Hc;}function
routine_collate($Gb){static$qb=[];if($Gb&&!$qb){foreach(collations()as$pb=>$xo){foreach((array)$xo
as$X)$qb[$X]=$pb;}}return($qb[$Gb]?"CHARACTER SET ".q($qb[$Gb])." ":"")."COLLATE";}function
create_routine($bl,array$J){$O=[];$o=$J["fields"];ksort($o);foreach($o
as$n){if($n["field"]!=""){$Rf=(preg_match("~^(".driver()->inout.")\$~",$n["inout"])?$n["inout"]:"");$l=(support("routine_default")&&$n["default"]!=""?(JUSH=="mssql"?" = ":" DEFAULT ").$n["default"]:"");$O[]="\n  ".(JUSH=="mssql"?"@$n[field]".process_type($n).$l.($Rf?" $Rf":""):($Rf?"$Rf ":"").idf_escape($n["field"]).process_type($n,routine_collate($n["collation"])).$l);}}$Ec="";$Ri=[];foreach(routine_options($bl)as$x=>$yo){$Y=idx($J["options"],$x,"");if($x=="DEFINER")$Ec=($Y?" $x=".implode("@",array_map('Adminer\q',explode("@",$Y,2))):"");elseif(!$yo){if($Y!="")$Ri[]="$x ".q($Y);}elseif($Y!=reset($yo)&&in_array($Y,$yo))$Ri[]=$Y;}$Bg=$J["language"];$Fc=preg_replace('~[\s;]+$~','',$J["definition"]);$Zc=(JUSH=="pgsql"||($Bg&&$Bg!="sql"));$qj=($O?implode(",",$O)."\n":"");return"CREATE$Ec $bl ".table(trim($J["name"])).(JUSH=="mssql"&&$bl=="PROCEDURE"?rtrim($qj):" ($qj)").($bl=="FUNCTION"?"\nRETURNS".process_type($J["returns"],routine_collate($J["returns"]["collation"])):"").($Bg?" LANGUAGE $Bg":"").($Ri?"\n".implode(" ",$Ri):"").($Zc?" AS ".q_dollar("\n".trim($Fc)."\n"):(JUSH=="mssql"?"\nAS":"")."\n$Fc;");}function
remove_definer($G){$Ec=implode("@",array_map('Adminer\idf_escape',explode("@",logged_user(),2)));return
preg_replace('(^([A-Z =]+) DEFINER='.preg_quote($Ec).')','\1',$G);}function
object_name($V,$S,array$e){return
str_replace(["{table}","{columns}"],[$S,implode("_",$e)],adminer()->namePattern($V));}function
format_foreign_key(array$q,$B=""){$k=$q["db"];$li=$q["ns"];return($B!=""?" CONSTRAINT ".idf_escape($B):"")." FOREIGN KEY (".implode(", ",array_map('Adminer\idf_escape',$q["source"])).") REFERENCES ".($k!=""&&$k!=$_GET["db"]?idf_escape($k).".":"").($li!=""&&$li!=$_GET["ns"]?idf_escape($li).".":"").idf_escape($q["table"])." (".implode(", ",array_map('Adminer\idf_escape',$q["target"])).")".(preg_match("~^(".driver()->onActions.")\$~",$q["on_delete"])?" ON DELETE $q[on_delete]":"").(preg_match("~^(".driver()->onActions.")\$~",$q["on_update"])?" ON UPDATE $q[on_update]":"").($q["deferrable"]?" $q[deferrable]":"");}function
tar_file($p,$tn){$I=pack("a100a8a8a8a12a12",$p,644,0,0,decoct($tn->size),decoct(time()));$wb=8*32;for($s=0;$s<strlen($I);$s++)$wb+=ord($I[$s]);$I
.=sprintf("%06o\0 ",$wb);echo$I,str_repeat("\0",512-strlen($I));$tn->send();echo
str_repeat("\0",511-($tn->size+511)%512);}function
doc_version(){$Pl=connection()->server_info;if(JUSH=='oracle'){preg_match('~(?:.* |^)(\d+)\.\d+\.\d+\.\d+\.\d+~s',$Pl,$A);return($A[1]>=18?$A[1]:"19");}$Jk=(JUSH=='sql'||connection()->flavor=='cockroach'?'~^\d+\.\d+~':'~^\d\.?\d~');$Ao=(preg_match($Jk,$Pl,$A)?$A[0]:"");if(JUSH=='mssql')return($Ao>=15?"sql-server-ver$Ao":($Ao==12?"azuresqldb-current":"sql-server-2017"));return$Ao;}function
doc_link(array$Hj,$in="📖"){$Ao=doc_version();$io=['sql'=>"https://dev.mysql.com/doc/refman/$Ao/en/",'sqlite'=>"https://www.sqlite.org/",'pgsql'=>"https://www.postgresql.org/docs/".(connection()->flavor=='cockroach'?"current":$Ao)."/",'mssql'=>"https://learn.microsoft.com/en-us/sql/",'oracle'=>"https://docs.oracle.com/en/database/oracle/oracle-database/$Ao/",];if(connection()->flavor=='maria'){$io['sql']="https://mariadb.com/kb/en/";$Hj['sql']=($Hj['mariadb']?:str_replace(".html","/",$Hj['sql']));}if(connection()->flavor=='cockroach'&&$Hj['cockroach']){$io['pgsql']="https://docs.cockroachlabs.com/docs/v$Ao/";$Hj['pgsql']=$Hj['cockroach'];}return($Hj[JUSH]?" <a href='".h($io[JUSH].$Hj[JUSH].(JUSH=='mssql'?"?view=$Ao":""))."'".target_blank()." class='doc' title='".'Documentation'."'>$in</a>":"");}function
db_size($k){if(!connection()->select_db($k))return"?";$I=0;foreach(table_status()as$T)$I+=$T["Data_length"]+$T["Index_length"];return
adminer()->formatSizeValue($I);}function
set_utf8mb4($i){static$O=false;if(!$O&&preg_match('~\butf8mb4~i',$i)){$O=true;echo"SET NAMES ".charset(connection()).";\n\n";}}if(DB==""&&isset($_GET["ns"]))redirect(remove_from_uri('ns'),null,301);if(!(DB!=""?connection()->select_db(DB):isset($_GET["sql"])||isset($_GET["dump"])||isset($_GET["database"])||isset($_GET["processlist"])||isset($_GET["privileges"])||isset($_GET["user"])||isset($_GET["variables"])||$_GET["script"]=="connect")){if(DB!=""||$_GET["refresh"]){restart_session();set_session("dbs",null);}if(DB!="")page_header('Database'.": ".h(DB),adminer()->error(),true,"","db");else{if(!isset($_GET["db"])&&support("single_db")){$j=adminer()->databases();if($j)redirect(ME."db=".url_escape($j[0]));}if($_POST["db"]&&!$m)queries_redirect(substr(ME,0,-1),'Databases have been dropped.',drop_databases($_POST["db"]));page_header('Select database',$m,false);echo"<p class='links'>\n";foreach(['database'=>'Create database','privileges'=>'Privileges','processlist'=>'Process list','variables'=>'Variables','status'=>'Status',]as$x=>$X){if(support($x))echo"<a href='".h(ME)."$x='>$X</a>\n";}echo"<p>".sprintf('%s version: %s through PHP extension %s',get_driver(DRIVER),"<b>".h(connection()->server_info)."</b>","<b>".connection()->extension."</b>")."\n","<p>".sprintf('Logged in as: %s',"<b>".h(logged_user())."</b>")."\n";$j=adminer()->databases();$je=$_GET["filter"];if($je!=""){foreach($j
as$x=>$k){if(stripos($k,$je)===false)unset($j[$x]);}}if($j){$ol=support("scheme");echo"<form method='post'>\n","<table class='checkable odds'".on('click','tableClick').on('dblclick','tableClick').">\n","<thead><tr>".(support("database")?"<td class='hover'>":"")."<th".(JUSH!='mssql'?" aria-sort='ascending'":"").">".'Database'.(get_session("dbs")!==null?" - <a href='".h(ME)."refresh=1'>".'Refresh'."</a>":"")."<th>".'Collation'."<th>".'Tables'."<th>".'Size'." - <a href='".h(ME)."dbsize=1'".on('click','ajaxSetHtml',ME."script=connect").">".'Compute'."</a>"."<tbody>\n";$j=($_GET["dbsize"]?count_tables($j):array_flip($j));$s=0;foreach($j
as$k=>$U){$al=h(preg_replace('~&db=[^&]*~','',ME))."db=".url_escape($k);$t="db-".($s++);echo"<tr>".(support("database")?"<td class='hover'>".checkbox("db[]",$k,in_array($k,(array)$_POST["db"]),"","","",$t):""),"<th><a href='$al' id='$t'>".h($k)."</a>";$Gb=h(db_collation($k,[]));echo"<td>".(support("database")?"<a href='$al".($ol?"&amp;ns=":"")."&amp;database=' title='".'Alter database'."'>$Gb</a>":$Gb),"<td align='right'><a href='$al&amp;schema=' id='tables-".h($k)."' title='".'Database schema'."'>".($_GET["dbsize"]?format_number($U):"?")."</a>","<td align='right' id='size-".h($k)."'>".($_GET["dbsize"]?db_size($k):"?"),"\n";}echo"</table>\n",(support("database")?"<div class='footer'><div>\n"."<fieldset><legend>".'Selected'." <span id='selected'></span></legend><div>\n"."<input type='hidden' name='all' value=''".on('click','countDbs').">\n"."<input type='submit' name='drop' value='".'Drop'."'".confirm().">\n"."</div></fieldset>\n"."</div></div>\n":""),input_token(),"</form>\n",script("tableCheck();");}$oa=adminer();$Qj=($oa
instanceof
Plugins?$oa->plugins:[]);$cd=($oa
instanceof
Plugins?$oa->drivers:[]);$Nc=design_checksums();if($Qj||$cd||$Nc){$xb=($oa
instanceof
Plugins?$oa->checksums():[]);$ui=Plugins::officialChecksums();$do=function($ho){return" (<a href='$ho'".target_blank()." class='update'>".VERSION."</a>)";};$Pj=function($fe)use($xb,$ui,$do){return($xb[$fe]&&$ui[$fe]&&$xb[$fe]!==$ui[$fe]?$do("https://www.adminer.org/plugins/?version=".VERSION):"");};echo"<div class='plugins'>\n","<h3>".'Loaded plugins'."</h3>\n<ul>\n";foreach($Qj
as$Nj){$Hk=new
\ReflectionObject($Nj);$Kc=Plugins::describe($Nj);echo"<li><b>".h(Plugins::pluginName($Nj))."</b>".($Kc!=""?": $Kc":"").$Pj(basename((string)$Hk->getFileName(),'.php'))."\n";}foreach($cd
as$t=>$B)echo"<li><b>".h($t)."</b>: ".h($B).$Pj(basename((string)$oa->driverFiles[$t],'.php'))."\n";if($Nc){$wi=official_design_checksums();foreach($Nc
as$p=>$Mc){list($B,$wb)=$Mc;$vi=$wi["$B/$p"];echo"<li><b>".h($p)."</b>".h($B?": $B":"").($vi&&$vi!==$wb?$do("https://www.adminer.org/?version=".VERSION."#extras"):"")."\n";}}echo"</ul>\n";adminer()->pluginsLinks();echo"</div>\n";}}page_footer("db");exit;}if(support("scheme")){if(DB!=""&&$_GET["ns"]!==""){if(!isset($_GET["ns"]))redirect(preg_replace('~&db=[^&]+~','\0&ns='.url_escape(get_schema()),relative_uri()));if(!set_schema($_GET["ns"]))page_header('Schema'.h(": $_GET[ns]"),adminer()->error(),true,"","ns");}}adminer()->afterConnect();class
TmpFile{private$handler;var$size=0;function
__construct(){$this->handler=tmpfile();}function
write($bc){$this->size+=strlen($bc);fwrite($this->handler,$bc);}function
send(){fseek($this->handler,0);fpassthru($this->handler);fclose($this->handler);}}if($_GET["select"]!=""&&($_POST["edit"]||$_POST["clone"])&&!$_POST["save"])$_GET["edit"]=$_GET["select"];if(isset($_GET["callf"]))$_GET["call"]=$_GET["callf"];if(isset($_GET["function"]))$_GET["procedure"]=$_GET["function"];if(isset($_GET["download"])){$a=$_GET["download"];$o=fields($a);header("Content-Type: application/octet-stream");$yo=array_merge((array)$_GET["where"],(array)$_GET["val"]);header("Content-Disposition: attachment; filename=".friendly_url("$a-".implode("_",$yo)).".".friendly_url($_GET["field"]));$M=[idf_escape($_GET["field"])];$H=driver()->select($a,$M,[where($_GET,$o)],$M);$J=($H?$H->fetch_row():[]);echo
driver()->value($J[0],$o[$_GET["field"]]);exit;}elseif(isset($_GET["table"])){$a=$_GET["table"];$o=fields($a);if(!$o)$m=adminer()->error();$T=table_status1($a);$B=adminer()->tableName($T);$m=$m?:h($T["Error"]);page_header(($o&&is_view($T)?$T['Engine']=='materialized view'?'Materialized view':'View':'Table').": ".($B!=""?$B:h($a)),$m,[],"",(!$o&&driver()->primary==""),($o?doc_link([JUSH=>driver()->tableHelp($a,is_view($T))]):""));$Zk=[];foreach($o
as$x=>$n)$Zk+=$n["privileges"];adminer()->selectLinks($T,(isset($Zk["insert"])||!support("table")?"":null));$f=$T["Comment"];if($f!="")echo"<p class='nowrap'>".'Comment'.": ".adminer()->commentValue('TABLE',$f)."\n";if($o)adminer()->tableStructurePrint($o,$T);function
tables_links(array$U){echo"<ul>\n";foreach($U
as$J){$_=preg_replace('~&ns=[^&]*~',"&ns=".url_escape($J["ns"]),ME);echo"<li><a href='".h($_."table=".url_escape($J["table"]))."'>".($J["ns"]!=$_GET["ns"]?"<b>".h($J["ns"])."</b>.":"").h($J["table"])."</a>";}echo"</ul>\n";}$Pf=driver()->inheritsFrom($a);if($Pf){echo"<h3>".'Inherits from'."</h3>\n";tables_links($Pf);}if(support("indexes")&&driver()->supportsIndex($T)){echo"<div>\n","<h3 id='indexes'>".'Indexes'."</h3>\n";$w=indexes($a);if($w)adminer()->tableIndexesPrint($w,$T);if(driver()->supportsAlterIndex($T))echo'<p class="links hover"><a href="'.h(ME).'indexes='.url_escape($a).'">'.'Alter indexes'."</a>\n";echo"</div>\n";}if(!is_view($T)&&driver()->supportsAlterTable($T)){if(fk_support($T)){echo"<div>\n","<h3 id='foreign-keys'>".'Foreign keys'."</h3>\n";$ve=foreign_keys($a);$za=function_exists('Adminer\alter_table');if($ve){echo"<table>\n","<thead><tr><th>".'Source'."<th>".'Target'."<th>".'ON DELETE'."<th>".'ON UPDATE'.($za?"<td class='hover'>":"")."<tbody>\n";$s=0;foreach($ve
as$B=>$q){$t="fk-".($s++);echo"<tr".(!is_int($B)?" title='".h($B)."'":"").">","<th id='$t'><i>".implode("</i>, <i>",array_map('Adminer\h',$q["source"]))."</i>";$_=($q["db"]!=""?preg_replace('~&db=[^&]*~',"&db=".url_escape($q["db"]),ME):($q["ns"]!=""?preg_replace('~&ns=[^&]*~',"&ns=".url_escape($q["ns"]),ME):ME));echo"<td><a href='".h($_."table=".url_escape($q["table"]))."'>".($q["db"]!=""&&$q["db"]!=DB?"<b>".h($q["db"])."</b>.":"").($q["ns"]!=""&&$q["ns"]!=$_GET["ns"]?"<b>".h($q["ns"])."</b>.":"").h($q["table"])."</a>","(<i>".implode("</i>, <i>",array_map('Adminer\h',$q["target"]))."</i>)","<td>".h($q["on_delete"]),"<td>".h($q["on_update"]),($za?'<td class="hover"><a href="'.h(ME.'foreign='.url_escape($a).'&name='.url_escape($B)).'"'." id='$t-alter' aria-labelledby='$t-alter $t'>".'Alter'.'</a>':''),"\n";}echo"</table>\n";}echo($za?'<p class="links hover"><a href="'.h(ME).'foreign='.url_escape($a).'">'.'Create foreign key'."</a>\n":''),"</div>\n";}if(support("check")){echo"<div>\n","<h3 id='checks'>".'Checks'."</h3>\n";$sb=driver()->checkConstraints($a);if($sb){echo"<table>\n";$s=0;foreach($sb
as$x=>$X){$t="check-".($s++);echo"<tr".($x!=$X?" title='".h($x)."'":"").">","<td id='$t'><code class='sql jush-".JUSH."'>".shorten_utf8(preg_replace('~\s+~',' ',ltrim($X)),80,"</code>"),"<td class='hover'><a href='".h(ME.'check='.url_escape($a).'&name='.url_escape($x))."' id='$t-alter' aria-labelledby='$t-alter $t'>".'Alter'."</a>","\n";}echo"</table>\n";}echo'<p class="links hover"><a href="'.h(ME).'check='.url_escape($a).'">'.'Create check'."</a>\n","</div>\n";}}if(support(is_view($T)?"view_trigger":"trigger")&&driver()->supportsAlterTable($T)){echo"<div>\n","<h3 id='triggers'>".'Triggers'."</h3>\n";$Jn=triggers($a);if($Jn){echo"<table>\n";$s=0;foreach($Jn
as$x=>$X){$t="trigger-".($s++);echo"<tr valign='top'><td>".h($X[0])."<td>".h($X[1])."<th id='$t'>".h($x)."<td class='hover'><a href='".h(ME.'trigger='.url_escape($a).'&name='.url_escape($x))."' id='$t-alter' aria-labelledby='$t-alter $t'>".'Alter'."</a>";$bl=$X[2];if($bl){$dl=preg_replace('~&ns=[^&]*~',"&ns=".url_escape($bl["ns"]),ME).'function='.url_escape($bl["function"]).'&name='.url_escape($bl["name"]);echo", <a href='".h($dl)."' title='".h($bl["name"])."' id='$t-function' aria-labelledby='$t-function $t'>".'Alter function'."</a>";}echo"\n";}echo"</table>\n";}echo'<p class="links hover"><a href="'.h(ME).'trigger='.url_escape($a).'">'.'Create trigger'."</a>\n","</div>\n";}$Vl=driver()->shadowTables($a);if($Vl){echo"<h3 id='shadow-tables'>".'Shadow tables'."</h3>\n";tables_links($Vl);}$Of=driver()->inheritedTables($a);if($Of){echo"<h3 id='partitions'>".'Inherited by'."</h3>\n";$vj=driver()->partitionsInfo($a);if($vj)echo"<p><code class='sql jush-".JUSH."'>BY ".h("$vj[partition_by]($vj[partition])")."</code>\n";tables_links($Of);}}elseif(isset($_GET["schema"])){page_header('Database schema',"",[],h(DB.($_GET["ns"]?".$_GET[ns]":"")));function
schema_column($S,array$Gk,array&$e){if(!isset($e[$S])){$e[$S]=0;foreach((array)idx($Gk,$S)as$B=>$Ik){if($B!=$S)$e[$S]=max($e[$S],schema_column($B,$Gk,$e)+1);}}return$e[$S];}function
type_class($V){foreach(['char'=>'text','date'=>'time|year','binary'=>'blob','enum'=>'set',]as$x=>$X){if(preg_match("~$x|$X~",$V))return" class='$x'";}}$Sm=[];$Um=[];$Tm=[];$ce=[];$ca=($_GET["schema"]?:$_COOKIE["adminer_schema-".str_replace(".","_",DB)]);preg_match_all('~([^:]+):([-0-9.]+)x([-0-9.]+)(_|$)~',$ca,$ah,PREG_SET_ORDER);foreach($ah
as$s=>$A){$Sm[$A[1]]=[(float)$A[2],(float)$A[3]];$Um[]="\n\t'".js_escape($A[1])."': [ $A[2], $A[3] ]";}$L=[];$Gk=[];$ve=[];$xa=driver()->allFields();$kf=[];$Vm=[];foreach(table_status('',true)as$S=>$T){if(!is_view($T)){if(adminer()->tableName($T)!=""&&!$T["dependent"])$Vm[$S]=$T;else$kf[$S]=true;}}foreach($Vm
as$S=>$T){$F=0;$L[$S]["fields"]=[];foreach($xa[$S]as$n){$F+=1.25;$ce[$S][$n["field"]]=$F;$L[$S]["fields"][$n["field"]]=$n;}foreach(adminer()->foreignKeys($S)as$X){if($X["db"]==""&&$X["ns"]==""&&!$kf[$X["table"]]){$ve[$S][]=$X;$Gk[$X["table"]][$S]=[];}}}$e=[];$Me=[];$No=[];$Te=[];foreach(array_keys($L)as$B)schema_column($B,$Gk,$e);arsort($e);foreach($e
as$B=>$d){$Bh=null;foreach((array)idx($ve,$B)as$X){if($X["table"]!=$B&&$L[$X["table"]])$Bh=($Bh===null?$e[$X["table"]]:min($Bh,$e[$X["table"]]));}$e[$B]=max($d,(int)$Bh-1);}$Xm=[];foreach($L
as$B=>$S){$d=$e[$B];$Me[$d][]=$B;$ln=.75*strlen($B);foreach($S["fields"]as$n)$ln=max($ln,.65*strlen($n["field"]));$Xm[$B]=ceil($ln)+1;$No[$d]=max(idx($No,$d,0),$Xm[$B]);}foreach($ve
as$B=>$xo){foreach($xo
as$X){$Se=$e[$B]+(idx($e,$X["table"],$e[$B])>$e[$B]?1:0);$Te[$Se]=idx($Te,$Se,0)+1;}}ksort($Me);$if=0;$Mo=0;$Jb=0;$ck=null;$Om=[];foreach($Me
as$d=>$U){if($ck!==null){$Jb=round($Jb+$No[$ck]+1.7+idx($Te,$d,0)*.1,1);$C=[];foreach($U
as$B){$Dm=0;$ic=0;$Wh=array_keys((array)idx($Gk,$B));foreach((array)idx($ve,$B)as$X)$Wh[]=$X["table"];foreach($Wh
as$Oh){if($L[$Oh]&&$e[$Oh]<$d){$Dm+=$L[$Oh]["pos"][0];$ic++;}}$C[$B]=($ic?$Dm/$ic:$if);}asort($C);$U=array_keys($C);}$wn=0;foreach($U
as$B){$F=1.25*count($L[$B]["fields"]);$L[$B]["pos"]=($Sm[$B]?:[$wn,$Jb]);$Om[$B]=$L[$B]["pos"][1];$wn+=2.5+$F;$if=max($if,$L[$B]["pos"][0]+2.5+$F);$Mo=max($Mo,round($L[$B]["pos"][1]+$No[$d],1));if(!$Sm[$B])$Tm[]="\n\t'".js_escape($B)."': [ ".$L[$B]["pos"][0].", ".$L[$B]["pos"][1]." ]";}$ck=$d;}$Hg=[];$Ua=[];foreach($ve
as$B=>$xo){foreach($xo
as$X){$dn=idx($Om,$X["table"],$Om[$B]);$gm=$Om[$B]+$No[$e[$B]];$Yk=($dn-1>$gm);$Fg=($Yk?$gm+1:min($Om[$B],$dn)-1);$Ta=idx($Ua,(string)$Fg,0);$Ua[(string)$Fg]=$Ta+1;$Fg=round($Yk?min($Fg+$Ta*.1,$dn-1):$Fg-$Ta*.1,1);while($Hg[(string)$Fg])$Fg-=.0001;$L[$B]["references"][$X["table"]][(string)$Fg]=[$X["source"],$X["target"]];$Gk[$X["table"]][$B][(string)$Fg]=$X["target"];$Hg[(string)$Fg]=true;}}echo'<div id="schema" style="height: ',$if,'em; width: ',$Mo,'em;">
<script',nonce(),'>
const tablePos = {',implode(",",$Um)."\n",'};
const tablePosDefault = {',implode(",",$Tm)."\n",'};
const em = qs(\'#schema\').offsetHeight / ',$if,';
document.onmousemove = schemaMousemove;
document.onmouseup = event => schemaMouseup(event, \'',js_escape(DB),'\');
</script>
';foreach($L
as$B=>$S){echo"<div class='table'".on('mousedown','schemaMousedown')." style='top: ".$S["pos"][0]."em; left: ".$S["pos"][1]."em; width: ".$Xm[$B]."em;'>",'<a href="'.h(ME).'table='.url_escape($B).'"><b>'.h($B)."</b></a>";foreach($S["fields"]as$n){$X='<span'.type_class($n["type"]).' title="'.h($n["type"].($n["length"]?"($n[length])":"").($n["null"]?" NULL":'')).'">'.h($n["field"]).'</span>';echo"<br>".($n["primary"]?"<i>$X</i>":$X);}foreach((array)$S["references"]as$en=>$Ik){foreach($Ik
as$Fg=>$Dk){$Gg=$Fg-$S["pos"][1];$Am=($Gg>0?"left: 100%; width: calc($Gg"."em - 100%)":"left: $Gg"."em");$Mo=($Gg>0?"100%":(-$Gg)."em");$s=0;foreach($Dk[0]as$fm)echo"\n<div class='references' title='".h($en)."' id='refs$Fg-".($s++)."' style='$Am"."; top: ".$ce[$B][$fm]."em; padding-top: .5em;'>"."<div style='border-top: 1px solid gray; width: $Mo;'></div></div>";}}foreach((array)$Gk[$B]as$en=>$Ik){foreach($Ik
as$Fg=>$fn){$Gg=$Fg-$S["pos"][1];$s=0;foreach($fn
as$cn)echo"\n<div class='references arrow' title='".h($en)."' id='refd$Fg-".($s++)."' style='left: $Gg"."em; top: ".$ce[$B][$cn]."em;'>"."<div style='height: .5em; border-bottom: 1px solid gray; width: ".(-$Gg)."em;'></div>"."</div>";}}echo"\n</div>\n";}foreach($L
as$B=>$S){foreach((array)$S["references"]as$en=>$Ik){if($L[$en]){foreach($Ik
as$Fg=>$Dk){$Ch=$if;$ih=-10;foreach($Dk[0]as$x=>$fm){$Sj=$S["pos"][0]+$ce[$B][$fm];$Tj=$L[$en]["pos"][0]+$ce[$en][$Dk[1][$x]];$Ch=min($Ch,$Sj,$Tj);$ih=max($ih,$Sj,$Tj);}echo"<div class='references' id='refl$Fg' style='left: $Fg"."em; top: $Ch"."em; padding: .5em 0;'><div style='border-right: 1px solid gray; margin-top: 1px; height: ".($ih-$Ch)."em;'></div></div>\n";}}}}echo'</div>
<p class="links"><a href="',h(ME."schema=".url_escape($ca)),'" id="schema-link">Permanent link</a>
';}elseif(isset($_GET["dump"])){$a=$_GET["dump"];if($_POST&&!$m){$l=["auto_increment"=>''];foreach(["type","routine","event","trigger"]as$Fm){if(support($Fm))$l[$Fm."s"]='';}save_settings(array_intersect_key($_POST+$l,array_flip(["output","format","db_style","schema_style","table_style","data_style"])+$l),"adminer_export");$wa=(DB==""||$_GET["ns"]==="");$U=array_flip((array)$_POST["tables"])+array_flip((array)$_POST["data"]);$Rd=dump_headers((count($U)==1?key($U):DB),($wa||count($U)>1));$gg=preg_match('~sql~',$_POST["format"]);if($gg){echo"-- Adminer ".VERSION." ".get_driver(DRIVER)." ".str_replace("\n"," ",connection()->server_info)." dump\n\n";if(JUSH=="sql"){echo"SET NAMES utf8;
SET time_zone = '+00:00';
SET foreign_key_checks = 0;
".($_POST["data_style"]?"SET sql_mode = 'NO_AUTO_VALUE_ON_ZERO';
":"")."
";connection()->query("SET time_zone = '+00:00'");connection()->query("SET sql_mode = ''");}}$Am=$_POST["db_style"];$j=[DB];if(DB==""){$j=$_POST["databases"];if(is_string($j))$j=explode("\n",rtrim(str_replace("\r","",$j),"\n"));}foreach((array)$j
as$k){adminer()->dumpDatabase($k);if(connection()->select_db($k)){if($gg&&$Am)echo
use_sql($k,$Am).";\n\n";foreach(($_GET["ns"]===""?(array)$_POST["schemas"]:(DB!=""||!support("scheme")?[""]:adminer()->schemas()))as$L){if($L!=""){if(DB==""&&information_schema(DB,$L))continue;set_schema($L);}if($gg&&$_POST["schema_style"]&&function_exists('Adminer\use_schema_sql'))echo
use_schema_sql($_GET["ns"],$_POST["schema_style"]).";\n\n";$xm=($_POST["table_style"]||$_POST["data_style"]?table_status('',true):[]);$Qd=[];$uc=[];foreach($xm
as$B=>$T){if($wa||in_array($B,(array)$_POST["tables"]))$Qd[$B]=$T;if($wa||in_array($B,(array)$_POST["data"]))$uc[$B]=$T;}if($gg){if($_POST["table_style"]=="DROP+CREATE"&&function_exists('Adminer\drop_sql'))echo
drop_sql($Qd);if($_POST["data_style"]=="TRUNCATE+INSERT"&&function_exists('Adminer\truncate_all_sql')){$Kn=[];foreach($uc
as$B=>$T){if(!is_view($T)&&!($_POST["table_style"]=="DROP+CREATE"&&isset($Qd[$B])))$Kn[]=$B;}echo
truncate_all_sql($Kn);}$ij="";if($_POST["types"]){foreach(types()as$t=>$V){$Fc=type_definition($t);$qi=($Fc["kind"]=='d'?"DOMAIN":"TYPE");if($Fc["definition"])$ij
.=($Am!='DROP+CREATE'?"DROP $qi IF EXISTS ".table($V).";;\n":"")."CREATE $qi ".table($V)." $Fc[definition];\n\n";else$ij
.="-- Could not export type ".preg_replace('~[\r\n]+~',' ',$V)."\n\n";}}if($_POST["routines"]){foreach(routines()as$J){$B=$J["ROUTINE_NAME"];$bl=$J["ROUTINE_TYPE"];$Nf=routine($J["SPECIFIC_NAME"],$bl);if($Nf["definition"]!=""){$i=create_routine($bl,["name"=>$B]+$Nf);set_utf8mb4($i);$ij
.=($Am!='DROP+CREATE'?"DROP $bl IF EXISTS ".table($B).";;\n":"")."$i;\n\n";}else$ij
.="-- Could not export ".strtolower($bl)." ".preg_replace('~[\r\n]+~',' ',$B)."\n\n";}}if($_POST["events"]){foreach(get_rows("SHOW EVENTS",null,"-- ")as$J){$i=remove_definer(get_val("SHOW CREATE EVENT ".idf_escape($J["Name"]),3));set_utf8mb4($i);$ij
.=($Am!='DROP+CREATE'?"DROP EVENT IF EXISTS ".idf_escape($J["Name"]).";;\n":"")."$i;;\n\n";}}echo($ij&&JUSH=='sql'?"DELIMITER ;;\n\n$ij"."DELIMITER ;\n\n":$ij);}if($_POST["table_style"]||$_POST["data_style"]){$Co=[];$Aj=[];$wk=[];foreach($xm
as$B=>$T){if(isset($xm[$T["partition_of"]]))$Aj[$T["partition_of"]][]=$B;else$wk[]=$B;}$Vi=[];while($wk){$B=array_shift($wk);$Vi[$B]=$xm[$B];$wk=array_merge((array)$Aj[$B],$wk);}foreach($Vi
as$B=>$T){$S=array_key_exists($B,$Qd);$sc=(array_key_exists($B,$uc)&&!array_intersect((array)$Aj[$B],array_keys($uc)));if($S||$sc){$tn=null;if($Rd=="tar"){$tn=new
TmpFile;ob_start([$tn,'write'],1e5);}adminer()->dumpTable($B,($S?$_POST["table_style"]:""),(is_view($T)?2:0));if(is_view($T))$Co[]=$B;elseif($sc){$o=fields($B);$M=["*"];$fc=convert_fields($o,$o);if($fc)$M[]=substr($fc,2);adminer()->dumpData($B,$_POST["data_style"],"",$M);}if($gg&&$_POST["triggers"]&&$S&&($Jn=trigger_sql($B)))echo"\nDELIMITER ;;\n$Jn\nDELIMITER ;\n";if($Rd=="tar"){ob_end_flush();tar_file((DB!=""?"":"$k/")."$B.csv",$tn);}elseif($gg)echo"\n";}}if($gg&&$_POST["table_style"]&&function_exists('Adminer\foreign_keys_sql')){foreach($Qd
as$B=>$T){if(!is_view($T))echo
foreign_keys_sql($B);}}if($gg){foreach($Co
as$Bo)adminer()->dumpTable($Bo,$_POST["table_style"],1);}if($Rd=="tar")echo
pack("x1024");}}}}adminer()->dumpFooter();exit;}page_header('Export',$m,($_GET["export"]!=""?["table"=>$_GET["export"]]:[]),h(DB));echo'
<form method="post">
<table class="layout">
';$yc=['','USE','DROP+CREATE','CREATE'];$ml=(JUSH=="mssql"?['','DROP+CREATE','CREATE']:$yc);$Wm=['','DROP+CREATE','CREATE'];$tc=['','TRUNCATE+INSERT','INSERT'];if(JUSH=="sql")$tc[]='INSERT+UPDATE';$J=get_settings("adminer_export");if(!$J)$J=["output"=>"text","format"=>"sql","db_style"=>(DB!=""?"":"CREATE"),"schema_style"=>"","table_style"=>"DROP+CREATE","data_style"=>"INSERT"];echo"<tr><th>".'Output'."<td>".html_radios("output",adminer()->dumpOutput(),$J["output"])."\n","<tr><th>".'Format'."<td>".html_radios("format",adminer()->dumpFormat(),$J["format"])."\n",(JUSH=="sqlite"?"":"<tr><th>".'Database'."<td>".html_select('db_style',$yc,$J["db_style"]).(support("type")?checkbox("types",1,$J["types"],'User types'):"").(support("routine")?checkbox("routines",1,$J["routines"],'Routines'):"").(support("event")?checkbox("events",1,$J["events"],'Events'):"")),(function_exists('Adminer\use_schema_sql')?"<tr><th>".'Schema'."<td>".html_select('schema_style',$ml,$J["schema_style"]):""),"<tr><th>".'Tables'."<td>".html_select('table_style',$Wm,$J["table_style"]).checkbox("auto_increment",1,$J["auto_increment"],'Auto Increment').(support("trigger")?checkbox("triggers",1,$J["triggers"],'Triggers'):""),"<tr><th>".'Data'."<td>".html_select('data_style',$tc,$J["data_style"]),'</table>
';adminer()->dumpPrint();echo'<p><input type=\'submit\' value=\'Export\'>
',input_token(),'
<table',on('click','dumpClick'),'>
';$ak=[];if($_GET["ns"]===""&&support("scheme")){echo"<thead><tr><th style='text-align: left;'>","<label class='block'><input type='checkbox' id='check-schemas' checked class='jsonly' title='".'All'."'".on('click','formCheck','^schemas\[').">".'Schema'."</label>","<tbody>\n";foreach(adminer()->schemas()as$L){if(!information_schema(DB,$L))echo"<tr><td>".checkbox("schemas[]",$L,true,$L,"","block")."\n";}}elseif(DB!=""){$ub=($a!=""?"":" checked");echo"<thead><tr>","<th style='text-align: left;'><label class='block'><input type='checkbox' id='check-tables'$ub class='jsonly' title='".'All'."'".on('click','formCheck','^tables\[').">".'Table'."</label>","<th style='text-align: right;'><label class='block'>".'Data'."<input type='checkbox' id='check-data'$ub class='jsonly' title='".'All'."'".on('click','formCheck','^data\[')."></label>","<tbody>\n";$Co="";$Zm=tables_list();foreach($Zm
as$B=>$V){$Zj=preg_replace('~_.*~','',$B);$ub=($a==""||$a==(substr($a,-1)=="%"?"$Zj%":$B));$gk="<tr><td>".checkbox("tables[]",$B,$ub,$B,"","block");if($V!==null&&!preg_match('~table~i',$V))$Co
.="$gk\n";else
echo"$gk<td align='right'><label class='block'><span id='Rows-".h($B)."'></span>".checkbox("data[]",$B,$ub)."</label>\n";$ak[$Zj]++;}echo$Co;if($Zm)echo
script("ajaxSetHtml('".js_escape(ME)."script=db');");}else{$j=adminer()->databases();echo"<thead><tr><th style='text-align: left;'>","<label class='block'>".($j?"<input type='checkbox' id='check-databases'".($a==""?" checked":"")." class='jsonly' title='".'All'."'".on('click','formCheck','^databases\[').">":"").'Database'."</label>","<tbody>\n";if($j){foreach($j
as$k){if(!information_schema($k)){$Zj=preg_replace('~_.*~','',$k);echo"<tr><td>".checkbox("databases[]",$k,$a==""||$a=="$Zj%",$k,"","block")."\n";$ak[$Zj]++;}}}else
echo"<tr><td><textarea name='databases' rows='10' cols='20'></textarea>";}echo'</table>
</form>
';$le=true;foreach($ak
as$x=>$X){if($x!=""&&$X>1){echo($le?"<p>":" ")."<a href='".h(ME)."dump=".url_escape("$x%")."'>".h($x)."</a>";$le=false;}}}elseif(isset($_GET["privileges"])){page_header('Privileges');echo'<p class="links"><a href="'.h(ME).'user=">'.'Create user'."</a>";$H=connection()->query("SELECT User, Host FROM mysql.".(DB==""?"user":"db WHERE ".q(DB)." LIKE Db")." ORDER BY Host, User");$Ke=$H;if(!$H)$H=connection()->query("SELECT SUBSTRING_INDEX(CURRENT_USER, '@', 1) AS User, SUBSTRING_INDEX(CURRENT_USER, '@', -1) AS Host");echo"<form><p>\n";hidden_fields_get();echo
input_hidden("db",DB),($Ke?"":input_hidden("grant")),"<table class='odds'>\n","<thead><tr><th>".'Username'."<th>".'Server'."<td class='hover'><tbody>\n";$s=0;while($J=$H->fetch_assoc()){$t="user-".($s++);echo"<tr><td id='$t'>".h($J["User"]),"<td id='$t-host'>".h($J["Host"]),'<td class="hover"><a href="'.h(ME.'user='.url_escape($J["User"]).'&host='.url_escape($J["Host"])).'"'." id='$t-edit' aria-labelledby='$t-edit $t $t-host'>".'Edit'."</a>\n";}if(!$Ke||DB!="")echo"<tr><td><input name='user' autocapitalize='off'>","<td><input name='host' value='localhost' autocapitalize='off'>","<td class='hover'><input type='submit' value='".'Edit'."'>\n";echo"</table>\n","</form>\n";}elseif(isset($_GET["sql"])){$Pg=driver()->lineComment();$hm="(?:\\s|\xEF\xBB\xBF|".driver()->blockComment()."[\s\S]*?\\*/|(?:$Pg)[^\n]*\n?|--\r?\n)";$qm="~^(?:$hm|;)*+(ATTACH|VACUUM\\b.*\\bINTO)\\b~is";if(!$m&&$_POST["export"]&&JUSH=="sqlite"&&preg_match($qm,$_POST["query"],$A)!==0)$m=sprintf('%s queries are not supported.',preg_match('~ATTACH~i',$A[1])?'ATTACH':'VACUUM INTO');if(!$m&&$_POST["export"]){save_settings(["output"=>$_POST["output"],"format"=>$_POST["format"]],"adminer_import");dump_headers("sql");if($_POST["format"]=="sql")echo"$_POST[query]\n";else{adminer()->dumpTable("","");adminer()->dumpData("","table",$_POST["query"]);adminer()->dumpFooter();}exit;}if(!$m&&$_POST["val"]){$ra=0;$Bm=true;$lb=[];$jl=0;foreach($_POST["val"]as$K)$jl+=count($K);$Wa=$jl>1&&driver()->begin();foreach($_POST["val"]as$Mm=>$K){$S=bracket_escape($Mm,true);$o=fields($S);$Nm=indexes($S);foreach($K
as$u=>$J){parse_str(bracket_escape($u,true),$Z);$Un=[];foreach($Z["where"]as$x=>$X)$Un[bracket_escape($x,true)]=$X;if(!$o||$Z["null"]||array_diff_key($Un,$o)||!unique_array($Un,$Nm)){$Bm=false;break
2;}$O=[];$M=[];foreach($J
as$pg=>$X){$x=bracket_escape($pg,true);$n=idx($o,$x);if(!$n){$Bm=false;break
3;}$O[idf_escape($x)]=(preg_match('~char|text~',$n["type"])||$X!=""?adminer()->processInput($n,$X):"NULL");$M[$pg]=$x;}$vk=where($Z,$o);if(!driver()->update($S,$O," WHERE $vk",0," ")){$Bm=false;break
2;}$ra+=connection()->affected_rows;$e=[];foreach($M
as$x)$e[]=idf_escape($x);$eo=driver()->select($S,$e,[$vk],$e);$di=($eo?$eo->fetch_row():[]);$kg=0;foreach($M
as$pg=>$x){$n=$o[$x];$_m=['type'=>(preg_match('~binary~',$n["type"])?'blob':$n["type"])];$lb["val[$Mm][$u][$pg]"]=select_value(idx($di,$kg++),"",$_m,null);}}}if($Wa&&$Bm)$Bm=driver()->commit();queries_redirect(null,lang_format(['%d item has been affected.','%d items have been affected.'],$ra),$Bm);if($Wa&&!$Bm)driver()->rollback();page_headers();page_messages($m);foreach($lb
as$B=>$X)echo"<div data-name='".h($B)."' hidden>$X</div>\n";exit;}restart_session();$of=&get_session("queries");$nf=&$of[DB];if(!$m&&$_POST["clear"]){$nf=[];redirect(remove_from_uri("history"));}stop_session();$pa=get_settings("adminer_import");if($_POST&&$pa)save_settings($pa,"adminer_import");page_header((isset($_GET["import"])?'Import':'SQL command'),$m);$Bd=0;function
query_error_line($in,$xi,$G,$Og){return
substr_count(substr($in,0,$xi),"\n")+($Og?:substr_count(substr($G,0,strspn($G," \t\r\n")),"\n")+1);}if(!$m&&$_POST&&!(isset($_GET["import"])&&adminer()->importProcess())){$Hc=driver()->delimiter;$ze=false;$p="";if(!isset($_GET["import"]))$G=$_POST["query"];elseif($_POST["webfile"]){$lm=adminer()->importServerPath();$lm=(file_exists($lm)?$lm:"compress.zlib://$lm.gz");$p=basename($lm);$ze=@fopen($lm,"rb");$G=($ze?fread($ze,1e6):false);}else{$G=get_file("sql_file",true,$Hc);$p=implode(", ",(array)$_FILES["sql_file"]["name"]);}if(is_string($G)){if(($qh=ini_bytes("memory_limit"))!="-1")ini_set("memory_limit",max($qh,strval(2*strlen($G)+memory_get_usage()+8e6)));if($G!=""&&strlen($G)<1e6){$pk=$G.(preg_match("~$Hc\\s*\$~",$G)?"":$Hc);if(!$nf||first(end($nf))!=$pk){restart_session();$nf[]=[$pk,time()];set_session("queries",$of);stop_session();}}$xi=0;$tk=0;$td=true;$hc=false;$xh=false;$h=connect();if($h&&DB!=""){$h->select_db(DB);if($_GET["ns"]!="")set_schema($_GET["ns"],$h);}$Lb=0;$Dd=[];$yk=driver()->quoteStart();$yn=microtime(true);while($G!=""){if(!$xi&&preg_match("~^$hm*+DELIMITER\\s+(\\S+)~i",$G,$A)){$Hc=preg_quote($A[1]);$G=substr($G,strlen($A[0]));$tk+=strlen($A[0]);}elseif(!$xi&&JUSH=='pgsql'&&preg_match("~^($hm*+COPY\\s+)[^;]+\\s+FROM\\s+stdin;~i",$G,$A)){$Hc="\n\\\\\\.\r?\n";$hc=true;$xi=strlen($A[0]);}elseif(!$xi&&JUSH=='pgsql'&&preg_match("~^$hm*+\\\\connect[ \t][^\n]*~",$G,$A)){$Hc="\n";$xh=true;$xi=strlen($A[0]);}else{preg_match("($Hc\\s*|$yk|\$)",$G,$A,PREG_OFFSET_CAPTURE,$xi);list($xe,$F)=$A[0];if(!$xe&&$ze&&!feof($ze))$G
.=fread($ze,1e5);else{if(!$xe&&rtrim($G)=="")break;$xi=$F+strlen($xe);if($xe&&!preg_match("(^$Hc)",$xe)){$xk=driver()->quoteEnd($xe);while(preg_match("($xk|\$)s",$G,$A,PREG_OFFSET_CAPTURE,$xi)){$kl=$A[0][0];if(!$kl&&$ze&&!feof($ze))$G
.=fread($ze,1e5);else{$xi=$A[0][1]+strlen($kl);if(!$A[1])break;}}}else{$pk=substr($G,0,$F+($hc?3:0));$G=substr($G,$xi);$qk=$tk;$tk+=$xi;$xi=0;if($hc||$xh){$Hc=driver()->delimiter;$hc=false;$xh=false;}$Db="<code class='jush-".JUSH."'>".adminer()->sqlCommandQuery($pk)."</code>";if(preg_match("~^$hm*+\$~",$pk)){echo($_POST["only_errors"]?"":"<pre>$Db</pre>\n");continue;}$td=false;$Lb++;$gk="<pre id='sql-$Lb'>$Db</pre>\n";if(JUSH=="sqlite"&&preg_match($qm,$pk,$A)!==0){echo$gk,"<p class='error'>".sprintf('%s queries are not supported.',preg_match('~ATTACH~i',$A[1])?'ATTACH':'VACUUM INTO')."\n";$Dd[]=" <a href='#sql-$Lb'>$Lb</a>";if(!$Bd&&!isset($_GET["import"]))$Bd=query_error_line($_POST["query"],$qk,$pk,0);if($_POST["error_stops"])break;}else{if(!$_POST["only_errors"]){echo$gk;ob_flush();flush();}$P=microtime(true);if(JUSH=="pgsql"&&preg_match("~^$hm*+\\\\connect\\s+(\"(?:[^\"]|\"\")+\"|[^\\s\";]+)\\s*;*\\s*\$~",$pk,$A)){$k=idf_unescape($A[1]);if(connection()->select_db($k)){if($h)$h->select_db($k);echo($_POST["only_errors"]?"":"<p class='message'>".'Database'.": ".h($k)." <span class='time'>(".format_time($P).")</span>\n");continue;}}elseif(connection()->multi_query($pk)&&$h&&preg_match("~^$hm*+USE\\b~i",$pk))$h->query($pk);do{$H=connection()->store_result();if(connection()->error){echo($_POST["only_errors"]?$gk:""),"<p class='error'>".'Error in query'.(connection()->errno?" (".connection()->errno.")":"").": ".adminer()->error()."\n";$Dd[]=" <a href='#sql-$Lb'>$Lb</a>";if(!$Bd&&!isset($_GET["import"]))$Bd=query_error_line($_POST["query"],$qk,$pk,driver()->errorLine($pk));if($_POST["error_stops"])break
2;}else{$_=ME."sql=".url_escape(trim($pk));$mn=" <span class='time'>(".format_time($P).")</span>".(strlen($_)<adminer()->sqlUrlLength()-100?" <a href='".h($_)."'>".'Edit'."</a>":"");$ra=connection()->affected_rows;$Go=($_POST["only_errors"]?"":driver()->warnings());$Ho="warnings-$Lb";if($Go)$mn
.=", <a href='#$Ho' class='toggle'>".'Warnings'."</a>";$Od="";$Pd="explain-$Lb";if(is_object($H)){$z=$_POST["limit"];$oi=$z;$kd=!$_POST["only_errors"];if($kd)echo"<form method='post'>\n";$Yi=print_select_result($H,$h,[],$oi,$kd);if(!$_POST["only_errors"]){$oi=max($H->num_rows,$oi);echo"<p class='sql-footer'>".($oi?($z&&$oi>$z?sprintf('%d / ',$z):"").lang_format(['%d row','%d rows'],$oi):""),$mn;if($h&&preg_match("~^($hm|\\()*+SELECT\\b~i",$pk)&&($Od=adminer()->explain($h,$pk,$Yi))!="")echo", <a href='#$Pd' class='toggle'>Explain</a>";if($kd)echo", <input type='submit' name='save' value='".'Save'."' class='jsonly' disabled"." title='".'Ctrl+click on a value to modify it.'."'".on('click','sqlSave','Saving…').">";$t="export-$Lb";echo", <a href='#$t' class='toggle'>".'Export'."</a><span id='$t' class='hidden'>: ".html_select("output",adminer()->dumpOutput(),$pa["output"])." ".html_select("format",adminer()->dumpFormat(),$pa["format"]).input_hidden("query",$pk)."<input type='submit' name='export' value='".'Export'."'".($z?"":on('click','sqlExport')).">".input_token()."</span>\n"."</form>\n";}}else{if(preg_match("~^$hm*+(CREATE|DROP|ALTER)$hm++(DATABASE|SCHEMA)\\b~i",$pk)){restart_session();set_session("dbs",null);stop_session();}if(!$_POST["only_errors"])echo"<p class='message' title='".h(connection()->info)."'>".lang_format(['Query executed OK, %d row affected.','Query executed OK, %d rows affected.'],$ra)."$mn\n";}echo($Go?"<div id='$Ho' class='hidden'>\n$Go</div>\n":""),($Od!=""?"<div id='$Pd' class='hidden explain'>\n$Od</div>\n":"");}$P=microtime(true);}while(connection()->next_result());}}}}}if($td)echo"<p class='message'>".'No commands to execute.'."\n";else{$Df=connection()->inTransaction();driver()->rollback();if($Df)echo"<pre><code class='jush-".JUSH."'>ROLLBACK".(JUSH=="mssql"?" TRANSACTION":"")." -- Adminer</code></pre>\n";if($_POST["only_errors"])echo"<p class='message'>".($p!=""?"<b>".h($p).":</b> ":"").lang_format(['%d query executed OK.','%d queries executed OK.'],$Lb-count($Dd))," <span class='time'>(".format_time($yn).")</span>\n";elseif($Dd&&$Lb>1)echo"<p class='error'>".'Error in query'.": ".implode("",$Dd)."\n";}}else
echo"<p class='error'>".upload_error($G)."\n";}echo'
<form method="post" enctype="multipart/form-data" id="form"';$fo="";if(!isset($_GET["import"]))echo
on('submit','sqlSubmit',remove_from_uri("sql|limit|error_stops|only_errors|history"),adminer()->sqlUrlLength());else
echo
on_upload_progress($fo);echo'>
';$Ld="<input type='submit' value='".'Execute'."' title='Ctrl+Enter'>";if(!isset($_GET["import"])){$pk=$_GET["sql"];if($_POST)$pk=$_POST["query"];elseif($_GET["history"]=="all")$pk=$nf;elseif($_GET["history"]!="")$pk=idx($nf[$_GET["history"]],0);echo"<p>";textarea("query",$pk,20,80,JUSH,$Bd,"title");echo($_POST?"":script("qs('textarea').focus();")),"<p>";adminer()->sqlPrintAfter();echo"$Ld\n","<label>".'Limit rows'.": <input type='number' name='limit' class='size' value='".h($_POST?$_POST["limit"]:$_GET["limit"])."'></label>\n";}else{$Ue=(extension_loaded("zlib")?"[.gz]":"");echo"<fieldset><legend>".'File upload'."</legend><div>",($fo?input_hidden(ini_get("session.upload_progress.name"),$fo):""),"<label for='sql-file'>SQL$Ue</label>: ".file_input(" name='sql_file[]' id='sql-file' multiple","\n$Ld"),($fo?" <progress class='jsonly hidden' max='1' value='0'></progress>":""),"</div></fieldset>\n";$Af=adminer()->importServerPath();if($Af)echo"<fieldset><legend>".'From server'."</legend><div>",sprintf('Webserver file %s',"<code>".h($Af)."$Ue</code>")," <input type='submit' name='webfile' value='".'Run file'."'>","</div></fieldset>\n";adminer()->importPrint();echo"<p>";}echo
checkbox("error_stops",1,($_POST?$_POST["error_stops"]:isset($_GET["import"])||$_GET["error_stops"]),'Stop on error')."\n",checkbox("only_errors",1,($_POST?$_POST["only_errors"]:isset($_GET["import"])||$_GET["only_errors"]),'Show only errors')."\n",input_token();if(!isset($_GET["import"])&&$nf){print_fieldset("history",'History',$_GET["history"]!="");for($X=end($nf);$X;$X=prev($nf)){$x=key($nf);list($pk,$mn,$pd)=$X;$t="history-$x";echo'<div><a href="'.h(ME."sql=&history=$x")."\" class='hover' id='$t' aria-labelledby='$t $t-query'>".'Edit'."</a>"." <span class='time' title='".@date('Y-m-d',$mn)."'>".@date("H:i:s",$mn)."</span>"." <code class='sql jush-".JUSH."' id='$t-query'>".shorten_utf8(preg_replace('~\s+~',' ',ltrim(preg_replace("~^(?:$Pg).*~m",'',$pk))),80,"</code>").($pd?" <span class='time'>($pd)</span>":"")."</div>\n";}echo"<input type='submit' name='clear' value='".'Clear'."'>\n","<a href='".h(ME."sql=&history=all")."'>".'Edit all'."</a>\n","</div></fieldset>\n";}echo'</form>
';}elseif(isset($_GET["edit"])){$a=$_GET["edit"];$o=fields($a);$Z=(isset($_GET["select"])?($_POST["check"]&&count($_POST["check"])==1?where_check($_POST["check"][0],$o):""):where($_GET,$o));$co=(isset($_GET["select"])?$_POST["edit"]:$Z);foreach($o
as$B=>$n){if((!$co&&!isset($n["privileges"]["insert"]))||adminer()->fieldName($n)=="")unset($o[$B]);}if($_POST&&!$m&&!isset($_GET["select"])){$Ug=relative_uri((string)$_POST["referer"]);if($_POST["insert"])$Ug=($co?null:relative_uri());elseif(!preg_match('~^.+&select=.+$~',$Ug))$Ug=ME."select=".url_escape($a);$w=indexes($a);$Vn=unique_array($_GET["where"],$w);$vk="\nWHERE $Z";if(isset($_POST["delete"]))queries_redirect($Ug,'Item has been deleted.',driver()->delete($a,$vk,$Vn?0:1));else{$O=[];foreach($o
as$B=>$n){$X=process_input($n);if($X!==false&&$X!==null)$O[idf_escape($B)]=$X;}if($co){if(!$O)redirect($Ug);queries_redirect($Ug,'Item has been updated.',driver()->update($a,$O,$vk,$Vn?0:1));if(is_ajax()){page_headers();page_messages($m);exit;}}else{$H=driver()->insert($a,$O);$Eg=($H?last_id($H):0);queries_redirect($Ug,sprintf('Item%s has been inserted.',($Eg?" $Eg":"")),$H);}}}$J=null;$G="";$mn="";if($Z){$M=[];$zl=["*"];foreach($o
as$B=>$n){if(isset($n["privileges"]["select"])){$Fa=($_POST["clone"]&&$n["auto_increment"]?"''":convert_field($n));$d=($Fa?"$Fa AS ":"").idf_escape($B);$M[]=$d;if($Fa)$zl[]=$d;}}$J=[];if(!support("table")){$M=["*"];$zl=$M;}if($M){$P=microtime(true);$H=driver()->select($a,$M,[$Z],$M,[],(isset($_GET["select"])?2:1));$G=str_replace("SELECT ".implode(", ",$M),"SELECT ".implode(", ",$zl),driver()->query);$mn=format_time($P);if(!$H)$m=adminer()->error();else{$J=$H->fetch_assoc();if(!$J)$J=false;}if(isset($_GET["select"])&&(!$J||$H->fetch_assoc()))$J=null;}}if(!$o&&driver()->primary!=""){if(!$Z){$H=driver()->select($a,["*"],[],["*"]);$J=($H?$H->fetch_assoc():false);if(!$J)$J=[driver()->primary=>""];}if($J){foreach($J
as$x=>$X){if(!$Z)$J[$x]=null;$o[$x]=["field"=>$x,"null"=>($x!=driver()->primary),"auto_increment"=>($x==driver()->primary)];}}}if($_POST["save"]){$Uj=[];foreach((array)$_POST["fields"]as$x=>$X)$Uj[bracket_escape($x,true)]=$X;$J=$Uj+($J?$J:[]);}edit_form($a,$o,$J,$co,$m,$G,$mn);}elseif(isset($_GET["create"])){function
referencable_primary($Bl){$I=[];foreach(table_status('',true)as$Qm=>$S){if($Qm!=$Bl&&!$S["dependent"]&&fk_support($S)){foreach(fields($Qm)as$n){if($n["primary"]){if($I[$Qm]){unset($I[$Qm]);break;}$I[$Qm]=$n;}}}}return$I;}$a=$_GET["create"];$xj=driver()->partitionBy;$Bj=($xj&&$a!=""?driver()->partitionsInfo($a):[]);$Fk=referencable_primary($a);$ve=[];foreach($Fk
as$Qm=>$n)$ve[str_replace("`","``",$Qm)."`".str_replace("`","``",$n["field"])]=$Qm;$cj=[];$T=[];$ki=false;if($a!=""){$cj=fields($a);$T=table_status1($a);$ki=(count($T)<2);}$za=($a==""||driver()->supportsAlterTable($T));$J=$_POST;$J["fields"]=(array)$J["fields"];if($J["auto_increment_col"])$J["fields"][$J["auto_increment_col"]]["auto_increment"]=true;if($_POST&&!$m)save_settings(["comments"=>$_POST["comments"],"defaults"=>$_POST["defaults"]]);if($_POST&&!process_fields($J["fields"])&&!$m){if($_POST["drop"])queries_redirect(substr(ME,0,-1),'Table has been dropped.',drop_tables([$a]));else{$o=[];$xa=[];$jo=false;$te=[];$bj=reset($cj);$ta=" FIRST";foreach($J["fields"]as$n){$q=$ve[$n["type"]];$Mn=($q!==null?$Fk[$q]:$n);if($n["field"]!=""){if(!$n["generated"])$n["default"]=null;$n["default_sql"]=($n["generated"]=="DEFAULT SQL");$lk=process_field($n,$Mn);$xa[]=[$n["orig"],$lk,$ta];if(!$bj||$lk!==process_field($bj,$bj)){$o[]=[$n["orig"],$lk,$ta];if($n["orig"]!=""||$ta||(JUSH=="sqlite"&&$n["comment"]!=""))$jo=true;}if($q!==null)$te[idf_escape($n["field"])]=($a!=""&&JUSH!="sqlite"?"ADD":" ").format_foreign_key(['table'=>$ve[$n["type"]],'source'=>[$n["field"]],'target'=>[$Mn["field"]],'on_delete'=>$n["on_delete"],],object_name("FOREIGN",trim($J["name"]),[$n["field"]]));$ta=" AFTER ".idf_escape($n["field"]);}elseif($n["orig"]!=""){$jo=true;$o[]=[$n["orig"]];}if($n["orig"]!=""){$bj=next($cj);if(!$bj)$ta="";}}$_j=[];if(in_array($J["partition_by"],$xj)){foreach($J
as$x=>$X){if(preg_match('~^partition~',$x))$_j[$x]=$X;}foreach($_j["partition_names"]as$x=>$B){if($B==""){unset($_j["partition_names"][$x]);unset($_j["partition_values"][$x]);}}$_j["partition_names"]=array_values($_j["partition_names"]);$_j["partition_values"]=array_values($_j["partition_values"]);if($_j==$Bj)$_j=[];}elseif(preg_match("~partitioned~",$T["Create_options"]))$_j=null;$sh='Table has been altered.';if($a==""){cookie("adminer_engine",$J["Engine"]);$sh='Table has been created.';}$B=trim($J["name"]);$Ug=ME.(support("table")?"table=":"select=").url_escape($B);$f=($J["Comment"]!=$T["Comment"]?$J["Comment"]:null);$wd=($J["Engine"]&&$J["Engine"]!=$T["Engine"]?$J["Engine"]:"");$H=alter_table($a,$B,(JUSH=="sqlite"&&($jo||$te||$f!==null||$wd)?$xa:$o),$te,$f,$wd,($J["Collation"]&&$J["Collation"]!=$T["Collation"]?$J["Collation"]:""),($J["Auto_increment"]!=""?number($J["Auto_increment"]):""),$_j);if($H&&!Queries::$queries&&$a!=""&&!$o&&!$te)redirect($Ug);queries_redirect($Ug,$sh,$H);}}$vm=($a!=""?"alter":"create");page_header(($a!=""?'Alter table':'Create table'),$m,["table"=>$a],h($a),$ki,doc_link(['sql'=>"$vm-table.html",'mariadb'=>($a!=""?"$vm-table":""),'pgsql'=>"sql-$vm"."table.html",'cockroach'=>"$vm-table",'mssql'=>"t-sql/statements/$vm-table-transact-sql",'sqlite'=>"lang_{$vm}table.html",'oracle'=>"sqlrf/".strtoupper($vm)."-TABLE.html",]));if(!$_POST){$Qn=driver()->types();$J=["Engine"=>$_COOKIE["adminer_engine"],"fields"=>[["field"=>"","type"=>(isset($Qn["int"])?"int":(isset($Qn["integer"])?"integer":"")),"on_update"=>""]],"partition_names"=>[""],];if($a!=""){$J=$T;$J["name"]=$a;$J["fields"]=[];if(!$_GET["auto_increment"])$J["Auto_increment"]="";foreach($cj
as$n){if($n["generated"])$n["default"]=ltrim($n["default"]);$n["generated"]=$n["generated"]?:(isset($n["default"])?($n["default_sql"]?"DEFAULT SQL":"DEFAULT"):"");$J["fields"][]=$n;}if($xj){$J+=$Bj;$J["partition_names"][]="";$J["partition_values"][]="";}}}$Hb=flat_collations();$xd=driver()->engines();foreach($xd
as$wd){if(!strcasecmp($wd,$J["Engine"])){$J["Engine"]=$wd;break;}}$dh=max_input_vars(13,20);if($dh){$kf=(count($J["fields"])>$dh?"":" hidden");echo"<p".($kf?" id='max-fields' data-columns='$dh'":"")." class='error$kf'>".max_input_vars_error()."\n";}echo'
<form method="post" id="form">
<p>
';if(support("columns")||$a==""){echo'Table name'.": <input name='name'".($a==""&&!$_POST?" autofocus":"")." data-maxlength='64' value='".h($J["name"])."' autocapitalize='off'>\n",(!$za?h($T["Engine"])."\n":($xd?html_select("Engine",[""=>"(".'engine'.")"]+$xd,$J["Engine"],on('change','helpClose').on_help_value())."\n":""));if($Hb)echo"<datalist id='collations'>".optionlist($Hb)."</datalist>\n",(preg_match("~sqlite|mssql~",JUSH)?"":"<input list='collations' name='Collation' value='".h($J["Collation"])."' placeholder='(".'collation'.")'>\n");echo"<input type='submit' value='".'Save'."'>\n";}if(support("columns")&&$za){echo"<div class='scrollable'>\n","<table id='edit-fields' class='nowrap'>\n";edit_fields($J["fields"],$Hb,"TABLE",$ve);echo"</table>\n",script("editFields();"),"</div>\n<p>\n",'Auto Increment'.": <input type='number' name='Auto_increment' class='size' value='".h($J["Auto_increment"])."'>\n",checkbox("defaults",1,($_POST?$_POST["defaults"]:get_setting("defaults")),'Default values',on('click','columnShowClick',6),"jsonly");$Ob=($_POST?$_POST["comments"]:get_setting("comments"));if(support("comment")){echo
checkbox("comments",1,$Ob,'Comment',on('click','editingCommentsClick',true),"jsonly").' ';$c=" name='Comment' data-maxlength='".(min_version(5.5)?2048:60)."'".($Ob?"":" class='hidden'");echo
adminer()->commentInput('TABLE',$c,$J["Comment"]);}echo'<p>
<input type=\'submit\' value=\'Save\'>
';}echo'
';if($a!="")echo'<input type=\'submit\' name=\'drop\' value=\'Drop\'',confirm(sprintf('Drop %s?',$a)),'>
';if($xj&&(JUSH=='sql'||$a=="")){$yj=preg_match('~RANGE|LIST~',$J["partition_by"]);print_fieldset("partition",'Partition by',$J["partition_by"]);echo"<p>".html_select("partition_by",array_merge([""],$xj),$J["partition_by"],on('change','partitionByChange').on_help_value('.','PARTITION BY $&'))."\n","(<input name='partition' value='".h($J["partition"])."'>)\n",'Partitions'.": <input type='number' name='partitions' class='size".($yj||!$J["partition_by"]?" hidden":"")."' value='".h($J["partitions"])."'>\n","<table id='partition-table'".($yj?"":" class='hidden'").">\n","<thead><tr><th>".'Partition name'."<th>".'Values'."<tbody>\n";foreach($J["partition_names"]as$x=>$X)echo'<tr>','<td><input name="partition_names[]" value="'.h($X).'" autocapitalize="off"'.($x==count($J["partition_names"])-1?on('input','partitionNameChange'):'').'>','<td><input name="partition_values[]" value="'.h(idx($J["partition_values"],$x)).'">';echo"</table>\n</div></fieldset>\n";}echo
input_token(),'</form>
';}elseif(isset($_GET["indexes"])){$a=$_GET["indexes"];$Jf=["PRIMARY","UNIQUE","INDEX"];$T=table_status1($a,true);$Gf=driver()->indexAlgorithms($T);if(preg_match('~MyISAM|M?aria'.(min_version(5.6,'10.0.5')?'|InnoDB':'').'~i',$T["Engine"]))$Jf[]="FULLTEXT";if(preg_match('~MyISAM|M?aria'.(min_version(5.7,'10.2.2')?'|InnoDB':'').'~i',$T["Engine"]))$Jf[]="SPATIAL";if(min_version('',11.7)&&preg_match('~MyISAM|InnoDB~i',$T["Engine"]))$Jf[]="VECTOR";$w=indexes($a);$o=fields($a);$ek=[];if(JUSH=="mongo"){$ek=$w["_id_"];unset($Jf[0]);unset($w["_id_"]);}$J=$_POST;if($J)save_settings(["index_options"=>$J["options"]]);if($_POST&&!$m&&!$_POST["add"]&&!$_POST["drop_col"]){$b=[];foreach($J["indexes"]as$v){$B=$v["name"];if(in_array($v["type"],$Jf)){$e=[];$Lg=[];$Lc=[];$Li=[];$Hf=(support("partial_indexes")?$v["partial"]:"");$Ff=(in_array($v["algorithm"],$Gf)?$v["algorithm"]:"");$O=[];ksort($v["columns"]);foreach($v["columns"]as$x=>$d){if($d!=""){$y=idx($v["lengths"],$x);$Jc=idx($v["descs"],$x);$Ki=idx($v["opclasses"],$x);$O[]=($o[$d]?idf_escape($d):$d).($y?"(".(+$y).")":"").($Ki!=""?" ".idf_escape($Ki):"").($Jc?" DESC":"");$e[]=$d;$Lg[]=($y?:null);$Lc[]=$Jc;$Li[]="$Ki";}}$Md=$w[$B];if($Md){ksort($Md["columns"]);ksort($Md["lengths"]);ksort($Md["descs"]);if($v["type"]==$Md["type"]&&array_values($Md["columns"])===$e&&(!$Md["lengths"]||array_values($Md["lengths"])===$Lg)&&array_values($Md["descs"])===$Lc&&(!$Md["opclasses"]||array_values($Md["opclasses"])===$Li)&&$Md["partial"]==$Hf&&(!$Gf||$Md["algorithm"]==$Ff)&&!$Md["invalid"]){unset($w[$B]);continue;}}if($e)$b[]=[$v["type"],$B,$O,$Ff,$Hf];}}foreach($w
as$B=>$Md)$b[]=[$Md["type"],$B,"DROP"];if(!$b)redirect(ME."table=".url_escape($a));queries_redirect(ME."table=".url_escape($a),'Indexes have been altered.',alter_indexes($a,$b));}page_header('Indexes',$m,["table"=>$a],h($a),false,doc_link(['sql'=>"create-index.html",'pgsql'=>"sql-createindex.html",'cockroach'=>"create-index",'mssql'=>"t-sql/statements/create-index-transact-sql",'sqlite'=>"lang_createindex.html",'oracle'=>"sqlrf/CREATE-INDEX.html",]));$ee=array_keys($o);if($_POST["add"]){foreach($J["indexes"]as$x=>$v){if($v["columns"][count($v["columns"])]!="")$J["indexes"][$x]["columns"][]="";}$v=end($J["indexes"]);if($v["type"]||array_filter($v["columns"],'strlen'))$J["indexes"][]=["columns"=>[1=>""]];}if(!$J){foreach($w
as$x=>$v){$w[$x]["name"]=$x;$w[$x]["columns"][]="";}$w[]=["columns"=>[1=>""]];$J["indexes"]=$w;}$Lg=(JUSH=="sql"||JUSH=="mssql");$Li=driver()->indexOpclasses();$Wl=($_POST?$_POST["options"]:get_setting("index_options"));$Rh=[];foreach($Jf
as$V)$Rh[$V]=str_replace("{table}",$a,adminer()->namePattern($V));echo'
<form method="post">
<div class="scrollable">
<table class="nowrap odds">
<thead><tr>
<th id="label-type">Index Type
';$zf=" class='idxopts".($Wl?"":" hidden")."'";if($Gf)echo"<th id='label-algorithm'$zf>".'Algorithm'.doc_link(['sql'=>'create-index.html#create-index-storage-engine-index-types','mariadb'=>'storage-engine-index-types/','pgsql'=>'indexes-types.html','cockroach'=>'create-index#parameters',]);echo'<th><input type="submit" hidden>','Columns'.($Lg?"<span$zf> (".'length'.")</span>":"");if($Lg||support("descidx"))echo
checkbox("options",1,$Wl,'Options',on('click','indexOptionsShow'),"jsonly")."\n";echo'<th id="label-name">Name
';if(support("partial_indexes"))echo"<th id='label-condition'$zf>".'Condition';echo'<td><noscript>',icon("plus","add[0]","+",'Add next'),'</noscript>
<tbody>
';if($ek){echo"<tr><td>PRIMARY<td>";foreach($ek["columns"]as$x=>$d)echo
select_input(" disabled",array_combine($ee,$ee),$d),"<label><input disabled type='checkbox'>".'descending'."</label> ";echo"<td><td>\n";}$kg=1;foreach($J["indexes"]as$v){if(!$_POST["drop_col"]||$kg!=key($_POST["drop_col"])){echo"<tr><td>".html_select("indexes[$kg][type]",[-1=>""]+$Jf,$v["type"],on('change','indexesChangeType',$Rh),"label-type");if($Gf)echo"<td$zf>".html_select("indexes[$kg][algorithm]",array_merge([""],$Gf),$v['algorithm'],"","label-algorithm");echo"<td>";ksort($v["columns"]);$s=1;foreach($v["columns"]as$x=>$d){echo"<span>".select_input(" name='indexes[$kg][columns][$s]' title='".'Column'."'".on('change','indexesChangeColumn',$Rh),($o&&($d==""||$o[$d])?array_combine($ee,$ee):[]),$d)," <span$zf>",($Lg?"<input type='number' name='indexes[$kg][lengths][$s]' class='size' value='".h(idx($v["lengths"],$x))."' title='".'Length'."'>":"");if($Li){$Ki=idx($v["opclasses"],$x);echo
html_select("indexes[$kg][opclasses][$s]",[""=>"(".'operator class'.")"]+array_combine($Li,$Li)+($Ki!=""?[$Ki=>$Ki]:[]),$Ki),doc_link(['pgsql'=>'indexes-opclass.html']);}echo(support("descidx")?checkbox("indexes[$kg][descs][$s]",1,idx($v["descs"],$x),'descending'):""),"<br>","</span></span>";$s++;}echo"<td><input name='indexes[$kg][name]' value='".h($v["name"])."' autocapitalize='off' aria-labelledby='label-name'>\n";if(support("partial_indexes"))echo"<td$zf><input name='indexes[$kg][partial]' value='".h($v["partial"])."' autocapitalize='off' aria-labelledby='label-condition'>\n";echo"<td>".icon("cross","drop_col[$kg]","x",'Remove',on('click','editingRemoveRow','indexes$1[type]')),(idx($w[$v["name"]],"invalid")?" <span class='error'>INVALID</span>":""),"\n";}$kg++;}echo'</table>
</div>
<p>
<input type=\'submit\' value=\'Save\'>
';if(support("concurrent_indexes"))echo
checkbox("concurrently",1,$_POST["concurrently"],"concurrently").doc_link(['pgsql'=>'sql-createindex.html#SQL-CREATEINDEX-CONCURRENTLY'])."\n";echo
input_token(),'</form>
';}elseif(isset($_GET["database"])){$J=$_POST;if($_POST&&!$m&&!$_POST["add"]){$B=trim($J["name"]);if($_POST["drop"]){$_GET["db"]="";queries_redirect(remove_from_uri("db|database"),'Database has been dropped.',drop_databases([DB]));}elseif($B!==DB){if(DB!=""){$_GET["db"]=$B;queries_redirect(preg_replace('~&db=[^&]*~','',ME)."db=".url_escape($B),'Database has been renamed.',rename_database($B,(string)$J["collation"]));}else{$j=explode("\n",str_replace("\r","",$B));$Bm=true;$Cg="";foreach($j
as$k){if(count($j)==1||$k!=""){if(!create_database($k,(string)$J["collation"]))$Bm=false;$Cg=$k;}}restart_session();set_session("dbs",null);queries_redirect(preg_replace('~&db=[^&]*~','',ME)."db=".url_escape($Cg),'Database has been created.',$Bm);}}else{if(!$J["collation"])redirect(substr(ME,0,-1));query_redirect("ALTER DATABASE ".idf_escape($B).(preg_match('~^[a-z0-9_]+$~i',$J["collation"])?" COLLATE $J[collation]":""),substr(ME,0,-1),'Database has been altered.');}}$vm=(DB!=""?"alter":"create");page_header(DB!=""?'Alter database':'Create database',$m,[],h(DB),false,doc_link(['sql'=>"$vm-database.html",'mariadb'=>(DB!=""?"":"$vm-database"),'pgsql'=>"sql-$vm"."database.html",'cockroach'=>"$vm-database",'mssql'=>"t-sql/statements/$vm-database-transact-sql",'oracle'=>"sqlrf/".strtoupper($vm)."-USER.html",]));$Hb=collations();$B=DB;if($_POST)$B=$J["name"];elseif(DB!="")$J["collation"]=db_collation(DB,$Hb);elseif(JUSH=="sql"){foreach(get_vals("SHOW GRANTS")as$Ke){if(preg_match('~ ON (`(([^\\\\`]|``|\\\\.)*)%`\.\*)?~',$Ke,$A)&&$A[1]){$B=stripcslashes(idf_unescape("`$A[2]`"));break;}}}echo'
<form method="post">
<p>
',($_POST["add"]||strpos($B,"\n")?"<textarea autofocus name='name' rows='10' cols='40'>\n".h($B).'</textarea><br>':'<input name="name" autofocus value="'.h($B).'" data-maxlength="64" autocapitalize="off">')."\n",($Hb?"<datalist id='collations'>".optionlist(flat_collations())."</datalist>"."<input list='collations' name='collation' value='".h($J["collation"])."' placeholder='(".'collation'.")'>".doc_link(['sql'=>"charset-charsets.html",'mariadb'=>"supported-character-sets-and-collations/",'mssql'=>"relational-databases/system-functions/sys-fn-helpcollations-transact-sql",]):"")."\n",'<input type=\'submit\' value=\'Save\'>
';if(DB!="")echo"<input type='submit' name='drop' value='".'Drop'."'".confirm(sprintf('Drop %s?',DB)).">\n";elseif(!$_POST["add"]&&$_GET["db"]=="")echo
icon("plus","add[0]","+",'Add next')."\n";echo
input_token(),'</form>
';}elseif(isset($_GET["scheme"])){$J=$_POST;$f=(support("comment")&&$_GET["ns"]!=""?schema_comment($_GET["ns"]):"");if($_POST&&!$m){$_=preg_replace('~&ns=[^&]*~','',ME)."ns=";if($_POST["drop"])query_redirect("DROP SCHEMA ".idf_escape($_GET["ns"]),$_,'Schema has been dropped.');else{$B=trim($J["name"]);$_
.=url_escape($B);$Yh=(support("comment")?$J["comment"]:$f);$H=true;$sh='Schema has been altered.';if($_GET["ns"]==""){$H=queries("CREATE SCHEMA ".idf_escape($B));$sh='Schema has been created.';}elseif($_GET["ns"]!=$B)$H=queries("ALTER SCHEMA ".idf_escape($_GET["ns"])." RENAME TO ".idf_escape($B));elseif($Yh===$f)redirect($_);if($H&&$Yh!==$f)$H=set_schema_comment($B,$Yh);queries_redirect($_,$sh,$H);}}$vm=($_GET["ns"]!=""?"alter":"create");page_header($_GET["ns"]!=""?'Alter schema':'Create schema',$m,[],"",false,doc_link(['pgsql'=>"sql-$vm"."schema.html",'cockroach'=>"$vm-schema",'mssql'=>"t-sql/statements/create-schema-transact-sql",]));if(!$J){$J["name"]=$_GET["ns"];$J["comment"]=$f;}echo'
<form method="post">
<p><input name="name" autofocus value="',h($J["name"]),'" autocapitalize="off">
<input type=\'submit\' value=\'Save\'>
';if($_GET["ns"]!="")echo"<input type='submit' name='drop' value='".'Drop'."'".confirm(sprintf('Drop %s?',$_GET["ns"])).">\n";echo(support("comment")?"<p>".'Comment'.": ".adminer()->commentInput('SCHEMA'," name='comment'",$J["comment"])."\n":""),input_token(),'</form>
';}elseif(isset($_GET["call"])){$ba=($_GET["name"]?:$_GET["call"]);$gl=(isset($_GET["callf"])?"FUNCTION":"PROCEDURE");$bl=routine($_GET["call"],$gl);$hg=(idx($bl["returns"],"type")=="trigger");page_header(($hg?'Triggers':'Call').": ".h($ba),$m,"#routines","",!$bl,(isset($_GET["callf"])?"":doc_link(['sql'=>"call.html",'pgsql'=>"sql-call.html",'cockroach'=>"call",'mssql'=>"t-sql/language-elements/execute-transact-sql",])));$Bf=[];$ij=[];foreach($bl["fields"]as$s=>$n){if(substr($n["inout"],-3)=="OUT"&&JUSH=='sql')$ij[$s]="@".idf_escape($n["field"])." AS ".idf_escape($n["field"]);if(!$n["inout"]||preg_match('~^(IN|OUTPUT)~',$n["inout"]))$Bf[]=$s;}if(!$m&&$_POST){$hb=[];foreach($bl["fields"]as$x=>$n){$X="";if(in_array($x,$Bf)){$X=process_input($n);if($X===false)$X="''";if(isset($ij[$x]))connection()->query("SET @".idf_escape($n["field"])." = $X");}if(isset($ij[$x]))$hb[]="@".idf_escape($n["field"]);elseif(in_array($x,$Bf))$hb[]=$X;}$Da=implode(", ",$hb);$G=(isset($_GET["callf"])||JUSH!="mssql"?(isset($_GET["callf"])?"SELECT ":"CALL ").(idx($bl["returns"],"type")=="record"?"* FROM ":"").table($ba)."($Da)":"EXEC ".table($ba).($Da!=""?" $Da":""));$P=microtime(true);$H=connection()->multi_query($G);$ra=connection()->affected_rows;echo
adminer()->selectQuery($G,$P,!$H);if(!$H)echo"<p class='error'>".adminer()->error()."\n";else{$h=connect();if($h)$h->select_db(DB);do{$H=connection()->store_result();if(is_object($H))print_select_result($H,$h);elseif(connection()->error)echo"<p class='error'>".adminer()->error()."\n";else
echo"<p class='message'>".lang_format(['Routine has been called, %d row affected.','Routine has been called, %d rows affected.'],$ra)." <span class='time'>".@date("H:i:s")."</span>\n";}while(connection()->next_result());if($ij)print_select_result(connection()->query("SELECT ".implode(", ",$ij)));}}if($hg){$Jn=driver()->routineTriggers($_GET["call"]);if($Jn){echo"<table>\n";foreach($Jn
as$s=>$J){$t="trigger-$s";$_=preg_replace('~&ns=[^&]*~',"&ns=".url_escape($J["ns"]),ME);echo"<tr><th id='$t'>".h($J["trigger"])."<td><a href='".h($_."table=".url_escape($J["table"])."#triggers")."'>".($J["ns"]!=$_GET["ns"]?"<b>".h($J["ns"])."</b>.":"").h($J["table"])."</a>"."<td class='hover'><a href='".h($_."trigger=".url_escape($J["table"])."&name=".url_escape($J["trigger"]))."'"." id='$t-alter' aria-labelledby='$t-alter $t'>".'Alter'."</a>\n";}echo"</table>\n";}}else{echo'<form method="post">
';if($Bf){echo"<table class='layout'>\n";foreach($Bf
as$x){$n=$bl["fields"][$x];$B=$n["field"];echo"<tr><th id='label-field-$x'>".adminer()->fieldName($n);$Y=idx($_POST["fields"],$B);$r=idx($_POST["function"],$B,"");if($Y!=""){if($n["type"]=="set")$Y=implode(",",$Y);}$l=$n["default"];if(!$_POST&&$l!=""){$jb='(:::?[\w ]+)?';if(preg_match("~^N?('(?:[^'\\\\]|'')*')$jb\$~",$l,$A))$Y=idf_unescape($A[1]);elseif(preg_match("~^([-+]?[\\d.]+)$jb\$~",$l,$A))$Y=$A[1];elseif(preg_match("~^NULL$jb\$~i",$l))$r="NULL";else{$Y=$l;$r="SQL";}}input($n,$Y,$r,false,false,"label-field-$x");echo"\n";}echo"</table>\n";}echo'<p>
<input type=\'submit\' value=\'Call\'>
',input_token(),'</form>
';}echo'
',adminer()->commentValue($gl,$bl['comment']);}elseif(isset($_GET["foreign"])){$a=$_GET["foreign"];$B=$_GET["name"];$J=$_POST;if($_POST&&!$m&&!$_POST["add"]&&!$_POST["change"]&&!$_POST["change-js"]){if(!$_POST["drop"]){$J["source"]=array_filter($J["source"],'strlen');ksort($J["source"]);$cn=[];foreach($J["source"]as$x=>$X)$cn[$x]=$J["target"][$x];$J["target"]=$cn;}$Wa=false;if(JUSH=="sqlite")$H=recreate_table($a,$a,[],[],[" $B"=>($J["drop"]?"":" ".format_foreign_key($J))]);else{$Xb=$J["constraint"];$b="ALTER TABLE ".table($a);$dd="$b DROP ".(JUSH=="sql"?"FOREIGN KEY ":"CONSTRAINT ").idf_escape($B?:'');if($J["drop"])$H=queries($dd);else{$ka=" ADD".format_foreign_key($J,$Xb);if($B=="")$H=queries($b.$ka);elseif(JUSH=="pgsql"||(JUSH=="sql"&&$Xb!=$B))$H=queries("$dd,$ka");else{$Wa=support("transaction_ddl")&&driver()->begin();$H=($Wa||idx(foreign_keys($a),$B)?queries($dd):true)&&queries($b.$ka)&&(!$Wa||driver()->commit());}}}queries_redirect(ME."table=".url_escape($a),($J["drop"]?'Foreign key has been dropped.':($B!=""?'Foreign key has been altered.':'Foreign key has been created.')),$H);if($Wa)driver()->rollback();if(!$J["drop"])$m='Source and target columns must have the same data type, there must be an index on the target columns and the referenced data must exist.';}$ki=false;if(!$_POST&&$B!=""){$ve=foreign_keys($a);$J=idx($ve,$B,[]);$ki=!$J;}$Qh=str_replace("{table}",$a,adminer()->namePattern("FOREIGN"));$Th="^".str_replace('\{columns\}','.*',preg_quote($Qh))."$";page_header(($B!=""?'Alter foreign key':'Create foreign key'),$m,["table"=>$a],h($B!=""?$B:$a),$ki,doc_link(['sql'=>"innodb-foreign-key-constraints.html",'mariadb'=>"foreign-keys/",'pgsql'=>"sql-createtable.html#SQL-CREATETABLE-PARMS-REFERENCES",'cockroach'=>"foreign-key",'mssql'=>"t-sql/statements/create-table-transact-sql",'oracle'=>"sqlrf/constraint.html",]));if($_POST){ksort($J["source"]);if($_POST["change"]||$_POST["change-js"])$J["target"]=[];else$J["source"][]="";}elseif($B!=""){$J["source"][]="";$J["constraint"]=$B;}else{$J["table"]=$a;$J["source"]=[""];$J["constraint"]=str_replace("{columns}","",$Qh);}echo'
<form method="post">
';$fm=array_keys(fields($a));if($J["db"]!="")connection()->select_db($J["db"]);$dj=null;if($J["ns"]!=""){$dj=get_schema();set_schema($J["ns"]);}$Ek=array_keys(array_filter(table_status('',true),function(array$T){return!$T["dependent"]&&fk_support($T);}));$cn=array_keys(fields(in_array($J["table"],$Ek)?$J["table"]:reset($Ek)));$c=on('change','foreignChange');echo"<p><label>".'Target table'.": ".html_select("table",$Ek,$J["table"],$c)."</label>\n";if(support("scheme")){$li=($J["ns"]!=""?$J["ns"]:$_GET["ns"]);$nl=array_filter(adminer()->schemas(),function($L)use($li){return!driver()->isSystem(DB,$L)||$L==$li||$L==$_GET["ns"];});echo"<label>".'Schema'.": ".html_select("ns",$nl,$li,$c)."</label>";if($dj!==null)set_schema($dj);}elseif(JUSH!="sqlite"){$_l=($J["db"]!=""?$J["db"]:DB);$zc=[];foreach(adminer()->databases()as$k){if(!driver()->isSystem($k)||$k==$_l||$k==DB)$zc[]=$k;}echo"<label>".'DB'.": ".html_select("db",$zc,$_l,$c)."</label>";}if($J["db"]!="")connection()->select_db(DB);echo
input_hidden("change-js"),'<noscript><p><input type=\'submit\' name=\'change\' value=\'Change\'></noscript>
<table',on('change','foreignName',$Th,$Qh),'>
<thead><tr><th id="label-source">Source<th id="label-target">Target<tbody>
';$kg=0;foreach($J["source"]as$x=>$X){echo"<tr>","<td>".html_select("source[".(+$x)."]",[-1=>""]+$fm,$X,($kg==count($J["source"])-1?on('change','foreignAddRow'):""),"label-source"),"<td>".html_select("target[".(+$x)."]",$cn,idx($J["target"],$x),"","label-target");$kg++;}echo'</table>
<p>
<label>ON DELETE: ',html_select("on_delete",[-1=>""]+explode("|",driver()->onActions),$J["on_delete"]),'</label>
<label>ON UPDATE: ',html_select("on_update",[-1=>""]+explode("|",driver()->onActions),$J["on_update"]),'</label>
',(support("deferrable")?html_select("deferrable",['NOT DEFERRABLE','DEFERRABLE','DEFERRABLE INITIALLY DEFERRED'],$J["deferrable"]):''),'<p>
<input type=\'submit\' value=\'Save\'>
<noscript><p><input type=\'submit\' name=\'add\' value=\'Add column\'></noscript>
';if($B!="")echo'<input type=\'submit\' name=\'drop\' value=\'Drop\'',confirm(sprintf('Drop %s?',$B)),'>
';if(JUSH!="sqlite"){print_fieldset("options",'Options',$J["constraint"]!=$B&&!preg_match("($Th)",$J["constraint"]));echo"<label>".'Name'.": <input name='constraint' value='".h($J["constraint"])."' autocapitalize='off'></label>\n","</div></fieldset>\n";}echo
input_token(),'</form>
';}elseif(isset($_GET["view"])){$a=$_GET["view"];$J=$_POST;$ej="VIEW";if(JUSH=="pgsql"&&$a!=""){$Q=table_status1($a);$ej=strtoupper($Q["Engine"]);}if($_POST&&!$m){$B=trim($J["name"]);$Fa=" AS\n$J[select]";$Ug=ME."table=".url_escape($B);$sh='View has been altered.';$V=($_POST["materialized"]?"MATERIALIZED VIEW":"VIEW");if(!$_POST["drop"]&&$a==$B&&JUSH!="sqlite"&&$V=="VIEW"&&$ej=="VIEW")query_redirect((JUSH=="mssql"?"ALTER":"CREATE OR REPLACE")." VIEW ".table($B).$Fa,$Ug,$sh);else{$gn="adminer_".uniqid();drop_create("DROP $ej ".table($a),"CREATE $V ".table($B).$Fa,"DROP $V ".table($B),"CREATE $V ".table($gn).$Fa,"DROP $V ".table($gn),($_POST["drop"]?substr(ME,0,-1):$Ug),'View has been dropped.',$sh,'View has been created.',$a,$B);}}$ki=false;if(!$_POST&&$a!=""){$J=view($a);$ki=!$J["select"];$J["name"]=$a;$J["materialized"]=($ej!="VIEW");if(!$m)$m=adminer()->error();}page_header(($a!=""?'Alter view':'Create view'),$m,["table"=>$a],h($a),$ki,doc_link(['sql'=>"create-view.html",'pgsql'=>"sql-createview.html",'cockroach'=>"create-view",'mssql'=>"t-sql/statements/create-view-transact-sql",'sqlite'=>"lang_createview.html",'oracle'=>"sqlrf/CREATE-VIEW.html",]));echo'
<form method="post">
<p>Name: <input name="name" value="',h($J["name"]),'" data-maxlength="64" autocapitalize="off">
',(support("materializedview")?" ".checkbox("materialized",1,$J["materialized"],'Materialized view'):""),'<p>';textarea("select",$J["select"]);echo'<p>
<input type=\'submit\' value=\'Save\'>
';if($a!="")echo'<input type=\'submit\' name=\'drop\' value=\'Drop\'',confirm(sprintf('Drop %s?',$a)),'>
';echo
input_token(),'</form>
';}elseif(isset($_GET["event"])){$aa=$_GET["event"];$Xf=["YEAR","QUARTER","MONTH","DAY","HOUR","MINUTE","WEEK","SECOND","YEAR_MONTH","DAY_HOUR","DAY_MINUTE","DAY_SECOND","HOUR_MINUTE","HOUR_SECOND","MINUTE_SECOND"];$xm=["ENABLED"=>"ENABLE","DISABLED"=>"DISABLE","SLAVESIDE_DISABLED"=>"DISABLE ON SLAVE"];$J=$_POST;if($_POST&&!$m){if($_POST["drop"])query_redirect("DROP EVENT ".idf_escape($aa),substr(ME,0,-1),'Event has been dropped.');elseif(in_array($J["INTERVAL_FIELD"],$Xf)&&isset($xm[$J["STATUS"]])){$ll="\nON SCHEDULE ".($J["INTERVAL_VALUE"]?"EVERY ".q($J["INTERVAL_VALUE"])." $J[INTERVAL_FIELD]".($J["STARTS"]?" STARTS ".q($J["STARTS"]):"").($J["ENDS"]?" ENDS ".q($J["ENDS"]):""):"AT ".q($J["STARTS"]))." ON COMPLETION".($J["ON_COMPLETION"]?"":" NOT")." PRESERVE";queries_redirect(substr(ME,0,-1),($aa!=""?'Event has been altered.':'Event has been created.'),queries(($aa!=""?"ALTER EVENT ".idf_escape($aa).$ll.($aa!=$J["EVENT_NAME"]?"\nRENAME TO ".idf_escape($J["EVENT_NAME"]):""):"CREATE EVENT ".idf_escape($J["EVENT_NAME"]).$ll)."\n".$xm[$J["STATUS"]]." COMMENT ".q($J["EVENT_COMMENT"]).rtrim(" DO\n$J[EVENT_DEFINITION]",";").";"));}}$ki=false;if(!$J&&$aa!=""){$K=get_rows("SELECT * FROM information_schema.EVENTS WHERE EVENT_SCHEMA = ".q(DB)." AND EVENT_NAME = ".q($aa));$ki=!$K;$J=reset($K);}page_header(($aa!=""?'Alter event'.": ".h($aa):'Create event'),$m,"#events","",$ki,doc_link(['sql'=>"create-event.html"]));echo'
<form method="post">
<table class="layout">
<tr><th>Name<td><input name="EVENT_NAME" value="',h($J["EVENT_NAME"]),'" data-maxlength="64" autocapitalize="off">
<tr><th title="datetime">Start<td><input name="STARTS" value="',h("$J[EXECUTE_AT]$J[STARTS]"),'">
<tr><th title="datetime">End<td><input name="ENDS" value="',h($J["ENDS"]),'">
<tr><th>Every
<td><input type="number" name="INTERVAL_VALUE" value="',h($J["INTERVAL_VALUE"]),'" class="size"> ',html_select("INTERVAL_FIELD",$Xf,$J["INTERVAL_FIELD"]),'<tr><th>Status<td>',html_select("STATUS",$xm,$J["STATUS"]),'<tr><th>Comment<td><input name="EVENT_COMMENT" value="',h($J["EVENT_COMMENT"]),'" data-maxlength="64">
<tr><th><td>',checkbox("ON_COMPLETION","PRESERVE",$J["ON_COMPLETION"]=="PRESERVE",'On completion preserve'),'</table>
<p>';textarea("EVENT_DEFINITION",$J["EVENT_DEFINITION"]);echo'<p>
<input type=\'submit\' value=\'Save\'>
';if($aa!="")echo'<input type=\'submit\' name=\'drop\' value=\'Drop\'',confirm(sprintf('Drop %s?',$aa)),'>
';echo
input_token(),'</form>
';}elseif(isset($_GET["procedure"])){$ba=($_GET["name"]?:$_GET["procedure"]);$bl=(isset($_GET["function"])?"FUNCTION":"PROCEDURE");$J=$_POST;$J["fields"]=(array)$J["fields"];if($_POST&&!process_fields($J["fields"])&&!$m){foreach($J["fields"]as$x=>$n){if($n["field"]=="")unset($J["fields"][$x]);}$Ci=routine($_GET["procedure"],$bl);$Ai=($Ci?routine_id($ba,$Ci):"");$ai=routine_id($J["name"],$J);$i=create_routine($bl,$J);$Ug=substr(ME,0,-1);$sh='Routine has been altered.';$o=$J["fields"];ksort($o);$o=array_values($o);$Nk=false;if(JUSH=="pgsql"&&$Ci){foreach($Ci["fields"]as$s=>$n){if($n["default"]!=""&&$o[$s]["default"]==""){$Nk=true;break;}}}if(!$_POST["drop"]&&$Ai==$ai&&!$Nk&&connection()->flavor!="mysql")queries_redirect($Ug,$sh,queries(substr_replace($i,(JUSH=="mssql"?' OR ALTER':' OR REPLACE'),6,0)));else{$gn="adminer_".uniqid();drop_create("DROP $bl $Ai",$i,"DROP $bl $ai",create_routine($bl,["name"=>$gn]+$J),"DROP $bl ".routine_id($gn,$J),$Ug,'Routine has been dropped.',$sh,'Routine has been created.',$ba,$J["name"]);}}$ki=false;if(!$_POST&&$ba!=""){$J=routine($_GET["procedure"],$bl);$ki=!$J;$J["name"]=$ba;}$el=strtolower($bl);page_header(($ba!=""?(isset($_GET["function"])?'Alter function':'Alter procedure').": ".h($ba):(isset($_GET["function"])?'Create function':'Create procedure')),$m,"#routines","",$ki,doc_link(['sql'=>"create-procedure.html",'mariadb'=>"create-$el/",'pgsql'=>"sql-create$el.html",'cockroach'=>"create-$el",'mssql'=>"t-sql/statements/create-$el-transact-sql",]));if(!$_POST&&$ba=="")$J["language"]="sql";$Hb=(JUSH=="sql"?flat_collations():[]);$cl=routine_languages();echo($Hb?"<datalist id='collations'>".optionlist($Hb)."</datalist>":""),'
<form method="post" id="form">
<p>Name: <input name="name" value="',h($J["name"]),'" data-maxlength="64" autocapitalize="off">
',($cl?"<label>".'Language'.": ".html_select("language",array_keys($cl),$J["language"],on('change','routineLanguage',$cl))."</label>\n":""),'<input type=\'submit\' value=\'Save\'>
<div class="scrollable">
<table id="edit-fields" class="nowrap">
';edit_fields($J["fields"],$Hb,$bl);if(isset($_GET["function"])){echo"<tr><td>".'Return type';edit_type("returns",(array)$J["returns"],$Hb,[],(JUSH=="pgsql"?["void","trigger"]:[]));}echo'</table>
',script("editFields();"),'</div>
<p>';textarea("definition",$J["definition"],20,80,($cl[$J["language"]]?:JUSH));echo'<p>
<input type=\'submit\' value=\'Save\'>
';if($ba!="")echo'<input type=\'submit\' name=\'drop\' value=\'Drop\'',confirm(sprintf('Drop %s?',$ba)),'>
';$fl=routine_options($bl);if($fl){$Si=false;foreach($fl
as$x=>$yo){$l=($yo?reset($yo):"");$J["options"][$x]=idx($J["options"],$x,$l);if($J["options"][$x]!=$l)$Si=true;}print_fieldset("options",'Options',$Si);echo"<table class='layout'>\n";foreach($fl
as$x=>$yo){$vg="label-option-$x";$pn=str_replace("_"," ",$x);$M=[];foreach($yo
as$Y)$M[$Y]=(strpos($Y,"$pn ")===0?substr($Y,strlen($pn)+1):$Y);echo"<tr><th id='$vg'>$pn<td>".($M?html_select("options[$x]",$M,$J["options"][$x],"",$vg):"<input name='options[$x]' value='".h($J["options"][$x])."' aria-labelledby='$vg' autocapitalize='off'>")."\n";}echo"</table>\n</div></fieldset>\n";}echo
input_token(),'</form>
';}elseif(isset($_GET["sequence"])){$da=$_GET["sequence"];$J=$_POST;if($_POST&&!$m){$_=substr(ME,0,-1);$B=trim($J["name"]);if($_POST["drop"])query_redirect("DROP SEQUENCE ".idf_escape($da),$_,'Sequence has been dropped.');elseif($da=="")query_redirect("CREATE SEQUENCE ".idf_escape($B),$_,'Sequence has been created.');elseif($da!=$B)query_redirect("ALTER SEQUENCE ".idf_escape($da)." RENAME TO ".idf_escape($B),$_,'Sequence has been altered.');else
redirect($_);}$ki=(!$_POST&&$da!=""&&!get_val("SELECT relname FROM pg_class WHERE relkind = 'S' AND relnamespace = ".driver()->nsOid." AND relname = ".q($da)));page_header(($da!=""?'Alter sequence'.": ".h($da):'Create sequence'),$m,"#sequences","",$ki,doc_link(['pgsql'=>"sql-createsequence.html",'cockroach'=>"create-sequence",]));if(!$J)$J["name"]=$da;echo'
<form method="post">
<p><input name="name" value="',h($J["name"]),'" autocapitalize="off">
<input type=\'submit\' value=\'Save\'>
';if($da!="")echo"<input type='submit' name='drop' value='".'Drop'."'".confirm(sprintf('Drop %s?',$da)).">\n";echo
input_token(),'</form>
';}elseif(isset($_GET["type"])){function
enum_values($Fc){$Y="'(?:[^']|'')*'";if(!preg_match('~^AS\s+ENUM\s*\(\s*('.$Y.'(?:\s*,\s*'.$Y.')*)\s*\)$~i',$Fc,$A))return
null;preg_match_all('~'.$Y.'~',$A[1],$ah);return$ah[0];}function
add_enum_values($V,$zi,$Xh){$Ei=enum_values($zi);$fi=enum_values($Xh);if($Ei===null||$fi===null)return
null;$I=[];$s=0;foreach($fi
as$Y){if($Y===idx($Ei,$s))$s++;else$I[]="ALTER TYPE ".idf_escape($V)." ADD VALUE $Y".($s<count($Ei)?" BEFORE ".$Ei[$s]:"");}return($s==count($Ei)?$I:null);}$ea=$_GET["type"];$J=$_POST;$Nn=($ea!=""?array_search($ea,types(true)):0);$V=($Nn?type_definition(+$Nn):[]);$qi=($V["kind"]=='d'?"DOMAIN":"TYPE");if($_POST&&!$m){$_=substr(ME,0,-1);$B=trim($J["name"]);$Fa=trim(str_replace("\r","",$J["as"]));$ci=(preg_match('~^AS\s+(?!ENUM\b|RANGE\b|\()~i',$Fa)?"DOMAIN":"TYPE");$sh='Type has been altered.';$b=(!$_POST["drop"]&&$ea!=""&&$ci==$qi?($Fa==$V["definition"]?[]:add_enum_values($ea,$V["definition"],$Fa)):null);if($b!==null){if($ea!=$B)$b[]="ALTER $qi ".idf_escape($ea)." RENAME TO ".idf_escape($B);if(!$b)redirect($_);$Wd=false;foreach($b
as$G){if(!queries($G)){$Wd=true;break;}}queries_redirect($_,$sh,!$Wd);}else{$gn="adminer_".uniqid();drop_create("DROP $qi ".idf_escape($ea),"CREATE $ci ".idf_escape($B)." $Fa","DROP $ci ".idf_escape($B),"CREATE $ci ".idf_escape($gn)." $Fa","DROP $ci ".idf_escape($gn),$_,'Type has been dropped.',$sh,'Type has been created.',$ea,$B);}}page_header(($ea!=""?'Alter type'.": ".h($ea):'Create type'),$m,"#user-types","",($Nn===false),doc_link(['pgsql'=>"sql-createtype.html",'cockroach'=>"create-type",]));if(!$J){$J["name"]=$ea;$J["as"]=($ea!=""?$V["definition"]:"AS ");}echo'
<form method="post">
<p>
','Name'.": <input name='name' value='".h($J['name'])."' autocapitalize='off'>\n";textarea("as",$J["as"]);echo"<p><input type='submit' value='".'Save'."'>\n";if($ea!="")echo"<input type='submit' name='drop' value='".'Drop'."'".confirm(sprintf('Drop %s?',$ea)).">\n";echo
input_token(),'</form>
';}elseif(isset($_GET["check"])){$a=$_GET["check"];$B="$_GET[name]";$J=$_POST;if($J&&!$m){$Ug=ME."table=".url_escape($a);$vh='Check has been dropped.';$th='Check has been altered.';$uh='Check has been created.';if(JUSH=="sqlite"&&!(min_version(3.53)&&($B==""||idx(driver()->checkConstraints($a),$B)!=$B))){$ka=($J["drop"]?"":($J["name"]!=""?"CONSTRAINT ".idf_escape($J["name"])." ":"")."CHECK ($J[clause])");queries_redirect($Ug,($J["drop"]?$vh:($B!=""?$th:$uh)),recreate_table($a,$a,[],[],[],"",[],"$B",$ka));}else{$b="ALTER TABLE ".table($a);$rb=" CHECK ($J[clause])";$gn="adminer_".uniqid();drop_create("$b DROP CONSTRAINT ".idf_escape($B),"$b ADD".($J["name"]!=""?" CONSTRAINT ".idf_escape($J["name"]):"").$rb,"$b DROP CONSTRAINT ".idf_escape($J["name"]),"$b ADD CONSTRAINT ".idf_escape($gn).$rb,"$b DROP CONSTRAINT ".idf_escape($gn),$Ug,$vh,$th,$uh,$B,$J["name"]);}}$ki=false;if(!$J){$vb=driver()->checkConstraints($a);$ki=($B!=""&&!$vb[$B]);$J=["name"=>($B==""?object_name("CHECK",$a,[]):($vb[$B]!=$B?$B:"")),"clause"=>$vb[$B]];}page_header(($B!=""?'Alter check':'Create check'),$m,["table"=>$a],h($B!=""?$B:$a),$ki,doc_link(['sql'=>"create-table-check-constraints.html",'mariadb'=>"constraint/",'pgsql'=>"ddl-constraints.html#DDL-CONSTRAINTS-CHECK-CONSTRAINTS",'cockroach'=>"check",'mssql'=>"relational-databases/tables/create-check-constraints",'sqlite'=>"lang_createtable.html#check_constraints",]));echo'
<form method="post">
<p><label>Name: <input name="name" value="',h($J["name"]),'" data-maxlength="64" autocapitalize="off"></label>
<p>';textarea("clause",$J["clause"]);echo'<p><input type=\'submit\' value=\'Save\'>
';if($B!="")echo'<input type=\'submit\' name=\'drop\' value=\'Drop\'',confirm(sprintf('Drop %s?',$B)),'>
';echo
input_token(),'</form>
';}elseif(isset($_GET["trigger"])){$a=$_GET["trigger"];$B="$_GET[name]";$In=trigger_options();$J=trigger($B,$a);$ki=($B!=""&&!$J);$Qh=str_replace("{table}",$a,adminer()->namePattern("TRIGGER"));$J+=["Trigger"=>strtr($Qh,["{timing}"=>"b","{event}"=>"i","{columns}"=>"","{type}"=>"row"])];if($_POST){if(!$m&&in_array($_POST["Timing"],$In["Timing"])&&in_array($_POST["Event"],$In["Event"])&&in_array($_POST["Type"],$In["Type"])){$Fi=" ON ".table($a);$dd="DROP TRIGGER ".idf_escape($B).(JUSH=="pgsql"?$Fi:"");$Ug=ME."table=".url_escape($a);if($_POST["drop"])query_redirect($dd,$Ug,'Trigger has been dropped.');else{if($B!="")queries($dd);queries_redirect($Ug,($B!=""?'Trigger has been altered.':'Trigger has been created.'),queries(create_trigger($Fi,$_POST)));if($B!="")queries(create_trigger($Fi,$J+["Type"=>reset($In["Type"])]));}}$J=$_POST;}page_header(($B!=""?'Alter trigger':'Create trigger'),$m,["table"=>$a],h($B!=""?$B:$a),$ki,doc_link(['sql'=>"create-trigger.html",'pgsql'=>"sql-createtrigger.html",'cockroach'=>"create-trigger",'mssql'=>"t-sql/statements/create-trigger-transact-sql",'sqlite'=>"lang_createtrigger.html",'oracle'=>"lnpls/CREATE-TRIGGER-statement.html",]));$Th=strtr(preg_quote($Qh),['\{timing\}'=>'[abi]','\{event\}'=>'[iud]*','\{columns\}'=>'.*','\{type\}'=>'(row|statement)']);$Gn=on('change','triggerChange',"^$Th$",$Qh);$ti=on('input','triggerChange',"^$Th$",$Qh);echo'
<form method="post" id="form">
<table class="layout">
<tr><th>Time
<td>',html_select("Timing",$In["Timing"],$J["Timing"],$Gn),'<tr><th>Event<td>',html_select("Event",$In["Event"],$J["Event"],$Gn),(in_array("UPDATE OF",$In["Event"])?" <input name='Of' value='".h($J["Of"])."' class='hidden'$ti>":""),'<tr><th>Type<td>',html_select("Type",$In["Type"],$J["Type"],$Gn),'<tr><th>Name<td><input name="Trigger" value="',h($J["Trigger"]),'" data-maxlength="64" autocapitalize="off">
</table>
',script("fire(qs('#form')['Timing'], 'change');"),'<p>';textarea("Statement",$J["Statement"]);echo'<p>
<input type=\'submit\' value=\'Save\'>
';if($B!="")echo'<input type=\'submit\' name=\'drop\' value=\'Drop\'',confirm(sprintf('Drop %s?',$B)),'>
';echo
input_token(),'</form>
';}elseif(isset($_GET["user"])){function
grant($Ke,array$jk,$e,$Fi){if(!$jk)return
true;if($jk==["ALL PRIVILEGES","GRANT OPTION"])return($Ke=="GRANT"?queries("$Ke ALL PRIVILEGES$Fi WITH GRANT OPTION"):queries("$Ke ALL PRIVILEGES$Fi")&&queries("$Ke GRANT OPTION$Fi"));return
queries("$Ke ".preg_replace('~(GRANT OPTION)\([^)]*\)~','\1',implode("$e, ",$jk).$e).$Fi);}function
queries_password($we,$oo,$Dj){remember_query(sprintf($we,$oo,"<password>"));return
connection()->query(sprintf($we,$oo,q($Dj)));}$fa=$_GET["user"];$jk=[""=>["All privileges"=>""]];foreach(get_rows("SHOW PRIVILEGES")as$J){foreach(explode(",",($J["Privilege"]=="Grant option"?"":$J["Context"]))as$cc)$jk[$cc=="File access on server"?"Server Admin":$cc][$J["Privilege"]]=$J["Comment"];}unset($jk["Server Admin"]["Usage"]);foreach($jk["Tables"]as$x=>$X)unset($jk["Databases"][$x]);$Zh=[];if($_POST){foreach($_POST["objects"]as$x=>$X)$Zh[$X]=(array)$Zh[$X]+idx($_POST["grants"],$x,[]);}$Le=[];$H=(isset($_GET["host"])?connection()->query("SHOW GRANTS FOR ".q($fa)."@".q($_GET["host"])):null);$ki=(isset($_GET["host"])&&!$H);if($H){while($J=$H->fetch_row()){if(preg_match('~GRANT (.*) ON (.*) TO ~',$J[0],$A)&&preg_match_all('~ *([^(,]*[^ ,(])( *\([^)]+\))?~',$A[1],$ah,PREG_SET_ORDER)){foreach($ah
as$X){if($X[1]!="USAGE")$Le["$A[2]$X[2]"][$X[1]]=true;if(preg_match('~ WITH GRANT OPTION~',$J[0]))$Le["$A[2]$X[2]"]["GRANT OPTION"]=true;}}}}if($_POST&&!$m){$Di=(isset($_GET["host"])?q($fa)."@".q($_GET["host"]):"''");if($_POST["drop"])query_redirect("DROP USER $Di",ME."privileges=",'User has been dropped.');else{$ei=q($_POST["user"])."@".q($_POST["host"]);$Dj=$_POST["pass"];$kc=false;$H=true;if($Di!=$ei){$kc=queries_password("CREATE USER %s IDENTIFIED BY ".($_POST["hashed"]?"PASSWORD %s":"%s"),$ei,$Dj);$H=$kc;}elseif($Dj!="")$H=queries_password("SET PASSWORD FOR %s = ".(min_version(8,99)||$_POST["hashed"]?"%s":"PASSWORD(%s)"),$ei,$Dj);if($H){$Xk=[];foreach($Zh
as$qi=>$Ke){if(isset($_GET["grant"]))$Ke=array_filter($Ke);$Ke=array_keys($Ke);if(isset($_GET["grant"]))$Xk=array_diff(array_keys(array_filter($Zh[$qi],'strlen')),$Ke);elseif($Di==$ei){$_i=array_keys((array)$Le[$qi]);$Xk=array_diff($_i,$Ke);$Ke=array_diff($Ke,$_i);unset($Le[$qi]);}if(preg_match('~^(.+)\s*(\(.*\))?$~U',$qi,$A)&&(!grant("REVOKE",$Xk,$A[2]," ON $A[1] FROM $ei")||!grant("GRANT",$Ke,$A[2]," ON $A[1] TO $ei"))){$H=false;break;}}}if($H&&isset($_GET["host"])){if($Di!=$ei)queries("DROP USER $Di");elseif(!isset($_GET["grant"])){foreach($Le
as$qi=>$Xk){if(preg_match('~^(.+)(\(.*\))?$~U',$qi,$A))grant("REVOKE",array_keys($Xk),$A[2]," ON $A[1] FROM $ei");}}}if($H&&!Queries::$queries)redirect(ME."privileges=");queries_redirect(ME."privileges=",(isset($_GET["host"])?'User has been altered.':'User has been created.'),$H);if($kc)connection()->query("DROP USER $ei");}}page_header((isset($_GET["host"])?'Username'.": ".h("$fa@$_GET[host]"):'Create user'),$m,["privileges"=>['','Privileges']],"",$ki,doc_link(['sql'=>"grant.html",'mariadb'=>"grant"]));$J=$_POST;if($J)$Le=$Zh;else{$J=$_GET+["host"=>get_val("SELECT SUBSTRING_INDEX(CURRENT_USER, '@', -1)")];$Le[(DB==""||$Le?"":idf_escape(addcslashes(DB,"%_\\"))).".*"]=[];}echo'<form method="post">
<table class="layout">
<tr><th>Server<td><input name="host" data-maxlength="60" value="',h($J["host"]),'" autocapitalize="off">
<tr><th>Username<td><input name="user" data-maxlength="80" value="',h($J["user"]),'" autocapitalize="off">
<tr><th>Password<td><input name="pass" id="pass" value="',h($J["pass"]),'" autocomplete="new-password">
',($J["hashed"]?"":script("typePassword(qs('#pass'));")),(min_version(8,99)?"":checkbox("hashed",1,$J["hashed"],'Hashed',on('click','hashedClick'))),'</table>

',"<table class='odds'>\n","<thead><tr><th colspan='2'>".'Privileges';$s=0;foreach($Le
as$qi=>$Ke){echo'<th>'.($qi!="*.*"?"<input name='objects[$s]' value='".h($qi)."' size='10' autocapitalize='off'>":input_hidden("objects[$s]","*.*")."*.*");$s++;}echo"<tbody>\n";foreach([""=>"","Server Admin"=>'Server',"Databases"=>'Database',"Tables"=>'Table',"Procedures"=>'Routine',]as$cc=>$Jc){foreach((array)$jk[$cc]as$ik=>$f){echo"<tr><td".($Jc?">$Jc<td":" colspan='2'").' lang="en" title="'.h($f).'">'.h($ik);$s=0;foreach($Le
as$qi=>$Ke){$B="'grants[$s][".h(strtoupper($ik))."]'";$Y=$Ke[strtoupper($ik)];if($cc=="Server Admin"&&$qi!=(isset($Le["*.*"])?"*.*":".*"))echo"<td>";elseif(isset($_GET["grant"]))echo"<td><select name=$B><option><option value='1'".($Y?" selected":"").">".'Grant'."<option value='0'".($Y=="0"?" selected":"").">".'Revoke'."</select>";else
echo"<td align='center'><label class='block'>","<input type='checkbox' name=$B value='1'".($Y?" checked":"").($ik=="All privileges"?" id='grants-$s-all'":($ik=="Grant option"?"":on('click','grantsClick',"grants-$s-all"))).">","</label>";$s++;}}}echo"</table>\n",'<p>
<input type=\'submit\' value=\'Save\'>
';if(isset($_GET["host"]))echo'<input type=\'submit\' name=\'drop\' value=\'Drop\'',confirm(sprintf('Drop %s?',"$fa@$_GET[host]")),'>
';echo
input_token(),'</form>
';}elseif(isset($_GET["processlist"])){if(support("kill")){if($_POST&&!$m){$sg=0;foreach((array)$_POST["kill"]as$X){if(adminer()->killProcess($X))$sg++;}queries_redirect(ME."processlist=",lang_format(['%d process has been killed.','%d processes have been killed.'],$sg),$sg||!$_POST["kill"]);}}page_header('Process list',$m);echo'
<form method="post">
<div class="scrollable">
<table class="nowrap checkable odds"',on('click','tableClick').on('dblclick','tableClick'),'>
';$s=-1;foreach(adminer()->processList()as$s=>$J){if(!$s){echo"<thead><tr lang='en'>".(support("kill")?"<td class='hover'>":"");foreach($J
as$x=>$X)echo"<th>$x".doc_link(['sql'=>"show-processlist.html#processlist_".strtolower($x),'pgsql'=>"monitoring-stats.html#PG-STAT-ACTIVITY-VIEW",'oracle'=>"refrn/V-SESSION.html",]);echo"<tbody>\n";}$uf=(JUSH=="sql"?"Id":"pid");echo"<tr>".(support("kill")?"<td class='hover'>".checkbox("kill[]",$J[$uf],0,"","","","process-$s"):"");foreach($J
as$x=>$X)echo"<td".($x==$uf?" id='process-$s'":"").">".($X!=""&&((JUSH=="sql"&&$x=="Info"&&preg_match("~Query|Killed~",$J["Command"]))||(JUSH=="pgsql"&&$x=="query")||(JUSH=="oracle"&&$x=="sql_text"))?"<code class='sql jush-".JUSH."' data-full='".h($X)."'>".shorten_utf8($X,100,"</code>").' <a href="'.h(($J["db"]!=""?preg_replace('~&db=[^&]*~','',ME)."db=".url_escape($J["db"])."&":ME)."sql=".url_escape($X)).'">'.'Clone'.'</a>'.' '.copy_icon():h($X));echo"\n";}echo'</table>
</div>
<p>
',script("copyCode(qsl('table'));");if(support("kill"))echo
format_number($s+1)."/".sprintf('%d in total',max_connections()),"<p><input type='submit' value='".'Kill'."'>\n";echo
input_token(),'</form>
',script("tableCheck();");}elseif($_GET["select"]!=""){$a=$_GET["select"];$T=table_status1($a);$w=indexes($a);$o=fields($a);$ve=column_foreign_keys($a);$yi=$T["Oid"];$Zk=[];$e=[];$rl=[];$Ui=[];$kn=null;foreach($o
as$x=>$n){$B=adminer()->fieldName($n);$Sh=html_entity_decode(strip_tags($B),ENT_QUOTES);if(isset($n["privileges"]["select"])&&$B!=""){$e[$x]=$Sh;if(is_shortable($n))$kn=adminer()->selectLengthProcess();}if(isset($n["privileges"]["where"])&&$B!="")$rl[$x]=$Sh;if(isset($n["privileges"]["order"])&&$B!="")$Ui[$x]=$Sh;$Zk+=$n["privileges"];}list($M,$Ne)=adminer()->selectColumnsProcess($e,$w);$M=array_unique($M);$Ne=array_unique($Ne);$eg=count($Ne)<count($M);$Z=adminer()->selectSearchProcess($o,$w,$T);$C=adminer()->selectOrderProcess($o,$w);if($eg){$C=array_values(array_filter($C,function($X)use($M){return
in_array(preg_replace('~ DESC( NULLS LAST)?$~','',$X),$M);}));}$z=adminer()->selectLimitProcess();if($_GET["val"]&&is_ajax()){header("Content-Type: text/plain; charset=utf-8");foreach($_GET["val"]as$Wn=>$J){$Eb=bracket_escape(key($J),true);$Fa=convert_field($o[$Eb]);$M=[$Fa?:idf_escape($Eb)];$Z[]=where_check(bracket_escape($Wn,true),$o);$I=driver()->select($a,$M,$Z,$M);if($I)echo
first($I->fetch_row());}exit;}$ek=$Zn=[];foreach($w
as$v){if($v["type"]=="PRIMARY"){$ek=array_flip($v["columns"]);$Zn=($M?$ek:[]);foreach($Zn
as$x=>$X){if(in_array(idf_escape($x),$M))unset($Zn[$x]);}break;}}if($yi&&!$ek){$ek=$Zn=[$yi=>0];$w[]=["type"=>"PRIMARY","columns"=>[$yi]];}if($_POST&&!$m){$Jo=$Z;if(!$_POST["all"]&&is_array($_POST["check"])){$vb=[];foreach($_POST["check"]as$rb)$vb[]=where_check($rb,$o);$Jo[]="((".implode(") OR (",$vb)."))";}$Lo=$Jo;$Jo=($Jo?"\nWHERE ".implode(" AND ",$Jo):"");if($_POST["export"]){save_settings(["output"=>$_POST["output"],"format"=>$_POST["format"]],"adminer_import");dump_headers($a);adminer()->dumpTable($a,"");$yl=($M?:["*"]);$fc=convert_fields($e,$o,$M);if($fc)$yl[]=substr($fc,2);$G="";if(is_array($_POST["check"])&&!$ek){$Be=implode(", ",$yl)."\nFROM ".table($a);$Pe=($Ne&&$eg?"\nGROUP BY ".implode(", ",$Ne):"").($C?"\nORDER BY ".implode(", ",$C):"");$Tn=[];foreach($_POST["check"]as$X)$Tn[]="(SELECT".limit($Be,"\nWHERE ".($Z?implode(" AND ",$Z)." AND ":"").where_check($X,$o).$Pe,1).")";$G=implode(" UNION ALL ",$Tn);}adminer()->dumpData($a,"table",$G,$yl,$Lo,($eg?$Ne:[]),$C);adminer()->dumpFooter();exit;}if(!adminer()->selectEmailProcess($Z,$ve)){if($_POST["save"]||$_POST["delete"]){$H=true;$ra=0;$Wa=false;$O=[];if(!$_POST["delete"]){foreach($o
as$B=>$X){$u=bracket_escape($B);if(isset($_POST["fields"][$u])||$_FILES["fields-$u"]){$X=process_input($o[$B]);if($X!==null&&($_POST["clone"]||$X!==false))$O[idf_escape($B)]=($X!==false?$X:idf_escape($B));}}}if($_POST["delete"]||$O){$G=($_POST["clone"]?"INTO ".table($a)." (".implode(", ",array_keys($O)).")\nSELECT ".implode(", ",$O)."\nFROM ".table($a):"");if($_POST["all"]||($ek&&is_array($_POST["check"]))||$eg){$H=($_POST["delete"]?driver()->delete($a,$Jo):($_POST["clone"]?queries("INSERT $G$Jo".driver()->insertReturning($a)):driver()->update($a,$O,$Jo)));$ra=connection()->affected_rows;if(is_object($H))$ra+=$H->num_rows;}else{$Wa=count((array)$_POST["check"])>1&&driver()->begin();foreach((array)$_POST["check"]as$X){$Io="\nWHERE ".($Z?implode(" AND ",$Z)." AND ":"").where_check($X,$o);$H=($_POST["delete"]?driver()->delete($a,$Io,1):($_POST["clone"]?queries("INSERT".limit1($a,$G,$Io)):driver()->update($a,$O,$Io,1)));if(!$H)break;$ra+=connection()->affected_rows;}if($Wa&&$H&&!driver()->commit())$H=false;}}$sh=lang_format(['%d item has been affected.','%d items have been affected.'],$ra);if($_POST["clone"]&&$H&&$ra==1){$Eg=last_id($H);if($Eg)$sh=sprintf('Item%s has been inserted.'," $Eg");}queries_redirect(remove_from_uri($_POST["all"]&&$_POST["delete"]?"page|next":""),$sh,$H);if($Wa)driver()->rollback();if(!$_POST["delete"]){$Uj=(array)$_POST["fields"];edit_form($a,array_intersect_key($o,$Uj),$Uj,!$_POST["clone"],$m);page_footer();exit;}}elseif(!$_POST["import"]){$H=true;$ra=0;$Wa=count((array)$_POST["val"])>1&&driver()->begin();foreach((array)$_POST["val"]as$Wn=>$J){$O=[];foreach($J
as$x=>$X){$x=bracket_escape($x,true);$O[idf_escape($x)]=(preg_match('~char|text|string~',$o[$x]["type"])||$X!=""?adminer()->processInput($o[$x],$X):"NULL");}$H=driver()->update($a,$O," WHERE ".($Z?implode(" AND ",$Z)." AND ":"").where_check(bracket_escape($Wn,true),$o),($eg||$ek?0:1)," ");if(!$H)break;$ra+=connection()->affected_rows;}if($Wa)$H=$H&&driver()->commit();queries_redirect(remove_from_uri(),lang_format(['%d item has been affected.','%d items have been affected.'],$ra),$H);if($Wa)driver()->rollback();}else{save_settings(["format"=>$_POST["separator"]],"adminer_import");$fe=get_file("csv_file",true);if(!is_string($fe))$m=upload_error($fe);elseif(!preg_match('~~u',$fe))$m='File must be in UTF-8 encoding.';else{$Ib=array_keys($o);$Dl=($_POST["separator"]=="csv"?",":($_POST["separator"]=="tsv"?"\t":";"));$oc=parse_csv($fe,$Dl);$ra=count($oc);driver()->begin();$K=[];foreach($oc
as$x=>$yo){if(!$x&&(driver()->primary!=""||!array_diff($yo,$Ib))){$Ib=$yo;$ra--;}else{$O=[];foreach($yo
as$s=>$Eb){$n=idx($o,$Ib[$s],["null"=>true]);$O[idf_escape($Ib[$s])]=($Eb==""&&$n["null"]?"NULL":q(csv_value($Eb)));}$K[]=$O;}}$H=(!$K||driver()->insertUpdate($a,$K,$ek));if($H)driver()->commit();queries_redirect(remove_from_uri("page|next"),lang_format(['%d row has been imported.','%d rows have been imported.'],$ra),$H);driver()->rollback();}}}}$Qm=adminer()->tableName($T);if(is_ajax()){page_headers();ob_start();}else
page_header('Select'.": $Qm",$m,[],"",(!$o&&support("table")),($o?doc_link([JUSH=>driver()->tableHelp($a,is_view($T))]):""));$O=null;if(isset($Zk["insert"])||!support("table")){$O="";foreach((array)$_GET["where"]as$X){$Y=$X["val"];if(is_array($Y))$Y=(count($Y)==1&&preg_match('~^val-(.*)~s',reset($Y),$A)?$A[1]:"");if($X["col"]!=""&&$Y!=""&&($X["op"]=="="||(!$X["op"]&&(is_array($X["val"])||!preg_match('~[_%]~',$Y)))))$O
.="&set[".url_escape(bracket_escape($X["col"]))."]=".url_escape($Y);}}adminer()->selectLinks($T,$O);if(!$e&&support("table"))echo"<p class='error'>".'Unable to select the table.'."\n";else{echo"<form id='form'>\n","<div hidden>";hidden_fields_get();echo(DB!=""?input_hidden("db",DB).(isset($_GET["ns"])?input_hidden("ns",$_GET["ns"]):""):""),input_hidden("select",$a),"</div>\n";adminer()->selectColumnsPrint($M,$e);adminer()->selectSearchPrint($Z,$rl,$w,$T);adminer()->selectOrderPrint($C,$Ui,$w);adminer()->selectLimitPrint($z);if($kn!==null)adminer()->selectLengthPrint($kn);adminer()->selectActionPrint($w);$km=[];foreach((array)$_GET["where"]as$X){if($X["op"]=="SQL")$km[]=$X["val"];}$pm=($km&&$_SERVER["HTTP_SEC_FETCH_SITE"]!="same-origin"?hash_hmac('sha256',json_encode([$a,$km]),$_SESSION["token"]):"");echo($pm?input_hidden("sql_sig",$pm):""),"</form>\n";if($pm&&$_GET["sql_sig"]!==$pm){echo"<p class='error'>".'Invalid CSRF token. Submit the form again.'.' '.'If you did not send this request from Adminer, close this page.'."\n";page_footer();exit;}$D=$_GET["page"];$ye=null;if($D=="last"){$ye=get_val(count_rows($a,$Z,$eg,$Ne));$D=floor(max(0,intval($ye)-1)/$z);}$xl=$M;$Oe=$Ne;if(!$xl){$xl[]="*";$fc=convert_fields($e,$o,$M);if($fc)$xl[]=substr($fc,2);}foreach($M
as$x=>$X){$n=$o[idf_unescape($X)];if($n&&($Fa=convert_field($n)))$xl[$x]="$Fa AS $X";}if(JUSH=="pgsql"||JUSH=="mssql"){foreach((array)$_GET["columns"]as$x=>$X){if(isset($xl[$x])&&$X["fun"])$xl[$x].=" AS ".idf_escape(apply_sql_function($X["fun"],($X["col"]!=""?$X["col"]:"*")));}}if(!$eg&&$Zn){foreach($Zn
as$x=>$X){$xl[]=idf_escape($x);if($Oe)$Oe[]=idf_escape($x);}}$H=driver()->select($a,$xl,$Z,$Oe,$C,$z,$D,true);if(!is_object($H))echo"<p class='error'>".(adminer()->error()?:'Unknown error.')."\n";else{$sd=[];$K=[];while($J=$H->fetch_assoc()){if($D&&JUSH=="oracle")unset($J["RNUM"]);$K[]=$J;}$bf=($z&&(support("cursor")?$_GET["next"]!="":count($K)>=$z));if(is_ajax()&&$bf)header("X-Next-Page: ".pagination_href($D+1));if($_GET["modify"]&&$K){$jh=max_input_vars(count($K[0])+1,20);echo($jh&&count($K)>$jh?"<p class='error'>".max_input_vars_error()."\n":"");}echo"<form method='post' enctype='multipart/form-data'".on_upload_progress($fo).">\n";if($_GET["page"]!="last"&&$z&&$Ne&&$eg&&JUSH=="sql")$ye=get_val(" SELECT FOUND_ROWS()");if(!$K)echo"<p class='message'>".'No rows.'."\n";else{$Sa=adminer()->backwardKeys($a,$Qm);$Uk=[];reset($M);foreach($K[0]as$x=>$X){if(!isset($Zn[$x])){$X=idx($_GET["columns"],key($M))?:[];$Uk[$x]=["fun"=>$X["fun"],"col"=>($M?$X["col"]:$x)];next($M);}}echo"<div class='scrollable'>","<table id='table' class='nowrap checkable odds'".on('click','tableClick').on('dblclick','tableClick').on('keydown','editingKeydown').">\n","<thead><tr>".(!$Ne&&$M?"":"<td class='hover check sticky'><input type='checkbox' id='all-page' class='jsonly' title='".'All rows on this page'."'".on('click','formCheck','^check').">");$Uh=[];$Bk=1;foreach($Uk
as$x=>$X){$n=$o[$X["col"]];$B=($n?adminer()->fieldName($n,$Bk):($X["fun"]?($X["col"]!=""?h($X["col"]):"*"):h($x)));if($B!=""){$Bk++;$Uh[$x]=$B;$d=idf_escape($x);$rf=remove_from_uri('(order|desc)[^=]*|page|next').'&order[0]='.url_escape($x);$Jc="&desc[0]=1";$cm=preg_replace('~ DESC( NULLS LAST)?$~','',$C[0]);$em=($cm==$d||$cm==$x);echo"<th id='th[".h(bracket_escape($x))."]'".($em?" aria-sort='".($cm==$C[0]?"ascending":"descending")."'":"").">";$Ge=apply_sql_function(h($X["fun"]),$B);$dm=isset($n["privileges"]["order"])||$X["fun"];echo($dm?"<a href='".h($rf.($em&&$cm==$C[0]?$Jc:''))."'>$Ge</a>":$Ge),doc_link([JUSH=>idx($n,"doc")]);$rh=($dm?"<a href='".h($rf.$Jc)."' title='".'descending'."' class='text'> ↓</a>":'');if(!$X["fun"]&&isset($n["privileges"]["where"]))$rh
.="<a href='#fieldset-search' title='".'Search'."' class='text jsonly'".on('click','selectSearch',$x)."> =</a>";echo($rh?"<span class='column'>$rh</span>":"");}}$Lg=[];if($_GET["modify"]){foreach($K
as$J){foreach($J
as$x=>$X)$Lg[$x]=max($Lg[$x],min(40,utf8_length((string)$X)));}}$mf=[];$lf=[];foreach((array)$_GET["where"]as$X){$X+=["col"=>"","op"=>"","val"=>""];$Eb=$X["col"];$ql=$X["val"];if(!is_array($ql)&&($ql!=""||preg_match('~NULL$~',$X["op"]))&&(!$X["op"]||in_array($X["op"],adminer()->operators($T)))){$Ng=strtr(preg_quote($ql),["%"=>".*?","_"=>"."]);$Jj=["LIKE %%"=>$Ng,"ILIKE %%"=>$Ng,"REGEXP"=>$ql]+(JUSH=="pgsql"?["~"=>$ql,"~*"=>$ql]:[])+($Eb!=""?[]:["="=>'^'.preg_quote($ql).'\z',"IN"=>'^(?:'.implode("|",array_map('preg_quote',array_map('trim',explode(",",$ql)))).')\z',"LIKE"=>"^$Ng\\z","ILIKE"=>"^$Ng\\z","FIND_IN_SET"=>'(?<=^|,)'.preg_quote($ql).'(?=,|\z)',]);foreach(($Eb!=""?[$Eb=>$o[$Eb]]:$o)as$B=>$n){if($Eb!=""||is_searchable($n,$X)){$Ji=$X["op"]?:(!preg_match('~'.text_type().'~',$n["type"])?"IN":(preg_match('~%~',$ql)?"LIKE":"LIKE %%"));if(isset($Jj[$Ji])){$yb=preg_match('~^ILIKE|\*$~',$Ji)||($Ji!="~"&&preg_match('~^(sql|mssql|sqlite)$~',JUSH));$mf[$B][]="(?".($yb?"i":"").":$Jj[$Ji])";}elseif($Ji=="IS NULL"&&$Eb=="")$lf[$B]=true;}}}}echo($Sa?"<th>".'Relations':"")."<tbody>\n";$jn=h(remove_from_uri("text_length")."&text_length=");if(is_ajax())ob_end_clean();foreach(adminer()->rowDescriptions($K,$ve)as$Nh=>$J){$Vn=unique_array($K[$Nh],$w);$Ze=($Vn||$eg);if(!$Vn){$Vn=[];foreach($K[$Nh]as$x=>$X){if(!in_array(idx(idx($Uk,$x,[]),"fun"),driver()->grouping))$Vn[$x]=$X;}}$Wn="";$s=0;foreach($Vn
as$x=>$X){$Tk=idx($Uk,$x,[]);if($M&&$Tk&&!isset($o[$Tk["col"]]))continue;$Ge=idx($Tk,"fun","");$Eb=($Ge?$Tk["col"]:$x);$n=(array)$o[$Eb];$dg=is_blob($n);if(!$Ge&&strlen($X)>64&&driver()->md5(idf_escape($Eb),$n)){$Ge="md5";$X=md5($dg?(string)driver()->value($X,$n):$X);}if($Ge){$Wn
.="&fun[$s]=".url_escape($Ge)."&col[$s]=".url_escape($Eb).($X!==null?"&val[$s]=".url_escape($X===false?"f":$X):"");$s++;}else$Wn
.="&".($X!==null?"where[".url_escape(bracket_escape($Eb))."]=".url_escape($X===false?"f":$X):"null[]=".url_escape($Eb));}$u=bracket_escape($Wn);$wg=function($x)use($u){$t="val[$u][".bracket_escape($x)."]";return(preg_match('~\s~',$t)?"":h($t));};$xg=array_filter(array_map($wg,($Ze?array_keys(array_intersect_key($Vn,$Uh)):[])));if(!$xg&&$Uh)$xg=array_filter([$wg(key($Uh))]);$xg=implode(" ",$xg);echo"<tr>".(!$Ne&&$M?"":"<td class='hover check sticky'>".($eg||information_schema(DB)?"":"<a href='".h(ME."edit=".url_escape($a).$Wn)."' class='edit'".($xg?" id='edit-$Nh' aria-labelledby='edit-$Nh $xg'":"").">".'edit'."</a> ").checkbox("check[]",substr($Wn,1),in_array(substr($Wn,1),(array)$_POST["check"]),"","","",$xg));foreach($J
as$x=>$X){if(isset($Uh[$x])){$Ge=$Uk[$x]["fun"];$Eb=$Uk[$x]["col"];$n=(array)$o[$x];if($X!=""&&(!isset($sd[$x])||$sd[$x]!=""))$sd[$x]=(is_mail($X)?$Uh[$x]:"");$_="";if(is_blob($n)&&$X!="")$_=ME.'download='.url_escape($a).'&field='.url_escape($x).$Wn;if(!$_&&$X!==null){foreach((array)$ve[$x]as$q){if(count($ve[$x])==1||end($q["source"])==$x){$_="";foreach($q["source"]as$s=>$fm)$_
.=where_link($s,$q["target"][$s],$K[$Nh][$fm]);$_=($q["db"]!=""?preg_replace('~&db=[^&]*~',"&db=".url_escape($q["db"]),ME):ME).'select='.url_escape($q["table"]).$_;if($q["ns"]!="")$_=preg_replace('~&ns=[^&]*~',"&ns=".url_escape($q["ns"]),$_);if(count($q["source"])==1)break;}}}if($Ge=="count"&&$Eb==""){$_=ME."select=".url_escape($a);$s=0;foreach((array)$_GET["where"]as$so){if(!array_key_exists($so["col"],$Vn))$_
.=where_link($s++,$so["col"],$so["val"],$so["op"]);}foreach($Vn
as$og=>$so){if(idx(idx($Uk,$og,[]),"fun")){$_="";break;}$_
.=where_link($s++,$og,$so);}}$sf=select_value($X,$_,$n,$kn,($Ge?[]:idx($mf,$x,[])));if($X===null&&!$Ge&&isset($lf[$x]))$sf="<mark>$sf</mark>";$u=bracket_escape($Wn);$t=h("val[$u][".bracket_escape($x)."]");$Wj=idx(idx($_POST["val"],$u),bracket_escape($x));$co=idx($n["privileges"],"update")&&!is_identity_always($n);$nd=$K[$Nh][$x];$od=!is_array($J[$x])&&!is_blob($n)&&is_utf8($nd)&&!$Ge&&!$n["generated"]&&$co;$V=($Ge=="min"||$Ge=="max"?$o[$Eb]["type"]:$n["type"]);$in=preg_match('~text|json|lob~',$V);$fg=preg_match(number_type(),$V)||preg_match('~^(avg|ceil|char_length|count|count distinct|floor|len|length|round|sum|time_to_sec)$~',$Ge);echo"<td id='$t'".($fg&&($X===null||is_numeric(strip_tags($sf))||$V=="money")?" class='number'":"");if(($_GET["modify"]&&$od&&$nd!==null)||$Wj!==null){$Ve=h($Wj!==null?$Wj:$nd);echo">".($in?"<textarea name='$t' cols='30' rows='".(substr_count($nd,"\n")+1)."'>\n$Ve</textarea>":"<input name='$t' value='$Ve' size='$Lg[$x]'>");}else{$Wg=(strpos($sf,"<i>…</i>")!==false);if($Wg&&!$Ge&&$n&&$X===$nd)$sf=preg_replace('~<i>…</i>((</\w+>)*)$~',"\\1<a href='".addcslashes($jn,'\\$')."'".on('click','selectLoadText').">…</a>",$sf);$md=adminer()->editVal($nd,$n);echo($co?" data-text='".($Wg?2:($in?1:0))."'".($od?"":" data-warning='".'Use the edit link to modify this value.'."'").($od&&!$Wg&&html_entity_decode(strip_tags($sf),ENT_QUOTES,"UTF-8")!==$md?" data-value='".h($md)."'":""):"").">$sf";}}}if($Sa)echo"<td>";adminer()->backwardKeysPrint($Sa,$K[$Nh]);echo"</tr>\n";}if(is_ajax())exit;echo"</table>\n","</div>\n";}if(!is_ajax()){$qa=get_settings("adminer_import");if($K||$D||$bf){$Kd=true;if($_GET["page"]!="last"){if(!$z||(count($K)<$z&&($K||!$D)))$ye=($D?$D*$z:0)+count($K);elseif(JUSH!="sql"||!$eg){$ye=($eg?null:found_rows($T,$Z));$Kd=!driver()->hasEstimatedRows();if($ye===null||(!$Kd&&$ye<max(1e4,2*($D+1)*$z))){$ye=first(slow_query(count_rows($a,$Z,$eg,$Ne)));$Kd=true;}}}if(!support("cursor"))$bf=(($ye===false?count($K)+1:$ye-$D*$z)>$z);$oj=($z&&($bf||$D));if($oj)echo($bf?'<p><a href="'.h(pagination_href($D+1)).'" class="loadmore"'.on('click','selectLoadMore','Loading…').'>'.'Load more data'.'</a>':''),"\n";echo"<div class='footer'><div>\n";if($oj){$hh=($ye===false?$D+($K?(count($K)>=$z?2:1):0):floor(($ye-1)/$z));echo"<fieldset><legend>".'Page'."</legend>";if(!support("cursor")){echo
pagination(0,$D).($D>5?" …":"");for($s=max(1,$D-4);$s<min($hh,$D+5);$s++)echo
pagination($s,$D);if($hh>0)echo($D+5<$hh?" …":""),($Kd&&$ye!==false?pagination($hh,$D):" <a href='".h(remove_from_uri("page")."&page=last")."' title='~$hh'>".'last'."</a>");}else
echo
pagination(0,$D).($D>1?" …":""),($D?pagination($D,$D):""),($bf?pagination($D+1,$D)." …":"");echo"</fieldset>\n";}echo"<fieldset>","<legend>".'Whole result'."</legend>";$Rc=($Kd?"":"~ ").$ye;$vg=($ye!==false?($Kd?"":"~ ").lang_format(['%d row','%d rows'],$ye):"");echo
checkbox("all",1,0,$vg,on('click','countRows',$Rc))."\n","</fieldset>\n";if(adminer()->selectCommandPrint())echo'<fieldset',($_GET["modify"]?'':" title='".'Ctrl+click on a value to modify it.'."'"),'>
<legend><a href=\'',h($_GET["modify"]?remove_from_uri("modify"):relative_uri()."&modify=1"),'\'>Modify</a></legend><div>
<input type=\'submit\' id=\'save\' value=\'Save\'',($_GET["modify"]||$_POST["val"]?'':" class='jsonly' disabled"),'>
</div></fieldset>

<fieldset><legend>Selected <span id="selected"></span></legend><div>
<input type=\'submit\' name=\'edit\' value=\'Edit\'>
',(support("sql")?"<input type='submit' name='clone' value='".'Clone'."'>\n":""),'<input type=\'submit\' name=\'delete\' value=\'Delete\'',confirm(),'>
</div></fieldset>
';$we=adminer()->dumpFormat();foreach((array)$_GET["columns"]as$d){if($d["fun"]||($d["col"]!=""&&!isset($o[$d["col"]]))){unset($we['sql']);break;}}if($we){print_fieldset("export",'Export'." <span id='selected2'></span>");$jj=adminer()->dumpOutput();echo($jj?html_select("output",$jj,$qa["output"])." ":""),html_select("format",$we,$qa["format"])," <input type='submit' name='export' value='".'Export'."'>\n","</div></fieldset>\n";}adminer()->selectEmailPrint(array_filter($sd,'strlen'),$e);echo"</div></div>\n";}if(adminer()->selectImportPrint())echo"<p>","<a href='#import' class='toggle'>".'Import'."</a>","<span id='import'".($_POST["import"]?"":" class='hidden'").">: ",($fo?input_hidden(ini_get("session.upload_progress.name"),$fo):""),file_input(" name='csv_file'"," ".html_select("separator",["csv"=>"CSV,","csv;"=>"CSV;","tsv"=>"TSV"],$qa["format"])." <input type='submit' name='import' value='".'Import'."'>".($fo?" <progress class='jsonly hidden' max='1' value='0'></progress>":"")),"</span>";echo
input_token(),"</form>\n",(!$Ne&&$M?"":script("tableCheck();"));}}}if(is_ajax()){ob_end_clean();exit;}}elseif(isset($_GET["variables"])){$Q=isset($_GET["status"]);page_header($Q?'Status':'Variables');$zo=($Q?adminer()->showStatus():adminer()->showVariables());if(!$zo)echo"<p class='message'>".'No rows.'."\n";else{echo"<table>\n";foreach($zo
as$J){echo"<tr>";$x=array_shift($J);echo"<th><code class='jush-".JUSH.($Q?"status":"set")."'>".h($x)."</code>";foreach($J
as$X)echo"<td>".nl_br(h($X));}echo"</table>\n";}}elseif(isset($_GET["script"])){header("Content-Type: application/json; charset=utf-8");if($_GET["script"]=="db"){$Em=["Data_length"=>0,"Index_length"=>0,"Data_free"=>0];foreach(table_status()as$B=>$T){json_row("Comment-$B",h($T["Comment"]).($T["Error"]?" <span class='error'>".h($T["Error"])."</span>":""));if(!is_view($T)||preg_match('~materialized~i',$T["Engine"])){foreach(["Engine","Collation"]as$x)json_row("$x-$B",h($T[$x]));foreach(array_keys($Em+["Auto_increment"=>0,"Rows"=>0])as$x){if(array_key_exists($x,$T))json_row("$x-$B",format_status($T,$x));if($T[$x]!=""&&isset($Em[$x]))$Em[$x]+=($T["Engine"]!="InnoDB"||$x!="Data_free"?$T[$x]:0);}}}if(function_exists('Adminer\db_status'))$Em=db_status();foreach($Em
as$x=>$X)json_row("sum-$x",adminer()->formatSizeValue($X));json_row("");}else{foreach(count_tables(adminer()->databases(false))as$k=>$X){json_row("tables-$k",format_number($X));json_row("size-$k",db_size($k));}json_row("");}exit;}else{if(!isset($_GET["select"])&&support("single_table")){$U=tables_list();if($U)redirect(ME.(support("table")?"table=":"select=").url_escape(key($U)));}$oh=ME.(isset($_GET["select"])?"select=&":"");$an=array_merge((array)$_POST["tables"],(array)$_POST["views"]);if($an&&!$m&&!$_POST["search"]){$H=true;$sh="";if(JUSH=="sql"&&$_POST["tables"]&&count($_POST["tables"])>1&&($_POST["drop"]||$_POST["truncate"]||$_POST["copy"]))queries("SET foreign_key_checks = 0");if($_POST["truncate"]){if($_POST["tables"])$H=truncate_tables($_POST["tables"]);$sh='Tables have been truncated.';}elseif($_POST["move"]){$H=move_tables((array)$_POST["tables"],(array)$_POST["views"],$_POST["target"]);$sh='Tables have been moved.';}elseif($_POST["copy"]){$H=copy_tables((array)$_POST["tables"],(array)$_POST["views"],$_POST["target"]);$sh='Tables have been copied.';}elseif($_POST["drop"]){if($_POST["views"])$H=drop_views($_POST["views"]);if($H&&$_POST["tables"])$H=drop_tables($_POST["tables"]);$sh='Tables have been dropped.';}elseif(JUSH=="sqlite"&&$_POST["check"]){foreach((array)$_POST["tables"]as$S){foreach(get_rows("PRAGMA integrity_check(".q($S).")")as$J)$sh
.="<b>".h($S)."</b>: ".h($J["integrity_check"])."<br>";}}elseif(JUSH=="mssql"&&$_POST["check"]){foreach((array)$_POST["tables"]as$S){foreach(get_rows("DBCC CHECKTABLE (".q(table($S)).") WITH TABLERESULTS")as$J)$sh
.="<b>".h($S)."</b>: ".h($J["MessageText"])."<br>";}}elseif(JUSH!="sql"){$H=(JUSH=="sqlite"?queries("VACUUM"):apply_queries("VACUUM".($_POST["optimize"]?" ANALYZE":""),(array)$_POST["tables"]));$sh='Tables have been optimized.';}elseif(!$_POST["tables"])$sh='No tables.';elseif($H=queries(($_POST["optimize"]?"OPTIMIZE":($_POST["check"]?"CHECK":($_POST["repair"]?"REPAIR":"ANALYZE")))." TABLE ".implode(", ",array_map('Adminer\idf_escape',$_POST["tables"])))){while($J=$H->fetch_assoc())$sh
.="<b>".h($J["Table"])."</b>: ".h($J["Msg_text"])."<br>";}queries_redirect(relative_uri(),$sh,$H);}page_header(($_GET["ns"]==""?'Database'.": ".h(DB):'Schema'.": ".h($_GET["ns"])),$m,true);if(adminer()->homepage()){if($_GET["ns"]!==""){if(support("scheme")&&support("comment")){$f=schema_comment($_GET["ns"]);if($f!="")echo"<p class='nowrap'>".'Comment'.": ".adminer()->commentValue('SCHEMA',$f)."\n";}$C=$_GET["order"];$De=($C||support("fast_status"));echo"<div>\n","<h3 id='tables-views'>".'Tables and views'."</h3>\n";$Zm=($De?table_status():tables_list());$je=$_GET["filter"];if($je!=""){foreach($Zm
as$S=>$Q){if(stripos("$S",$je)===false)unset($Zm[$S]);}}if(!$Zm)echo"<p class='message'>".'No tables.'."\n";else{echo"<form method='post'>\n";if(support("table")){echo"<fieldset><legend>".'Search data in tables'." <span id='selected2'></span></legend><div>";$Ji=idx($_POST,"op",JUSH=="elastic"?"should":"LIKE %%");echo
html_select("op",adminer()->operators(),$Ji);$G=($_POST?$_POST["query"]:$_GET["query"]);echo" <input type='search' name='query' value='".h($G!=""?$G:$je)."'".on('keydown','submitKeydown','search').">"," <input type='submit' name='search' value='".'Search'."'>\n","</div></fieldset>\n";if(!$m&&(!$_POST||$_POST["search"])&&$G!="")search_tables($G,$Ji);}echo"<div class='scrollable'>\n","<table class='nowrap checkable odds'".on('click','tableClick').on('dblclick','tableClick').">\n",'<thead><tr>','<td class="hover"><input id="check-all" type="checkbox" class="jsonly" title="'.'All'.'"'.on('click','formCheck','^(tables|views)\[').'>';$e=["Name"=>(support("table")||support("indexes")?['Table',"table",'Show structure']:['Table']),"Engine"=>['Engine'.doc_link(['sql'=>'storage-engines.html'])],];$Hb=collations();if($Hb)$e["Collation"]=['Collation'.doc_link(['sql'=>'charset-charsets.html','mariadb'=>'supported-character-sets-and-collations/'])];if(function_exists('Adminer\alter_table'))$e["Data_length"]=['Data Length'.doc_link(['sql'=>'show-table-status.html','pgsql'=>'functions-admin.html#FUNCTIONS-ADMIN-DBOBJECT','oracle'=>'refrn/ALL_TABLES.html']),"create",'Alter table',];if(support("indexes"))$e["Index_length"]=['Index Length'.doc_link(['sql'=>'show-table-status.html','pgsql'=>'functions-admin.html#FUNCTIONS-ADMIN-DBOBJECT']),"indexes",'Alter indexes',];$e["Data_free"]=['Data Free'.doc_link(['sql'=>'show-table-status.html']),"edit",'New item'];if(function_exists('Adminer\alter_table'))$e["Auto_increment"]=['Auto Increment'.doc_link(['sql'=>'example-auto-increment.html','mariadb'=>'auto_increment/']),"auto_increment=1&create",'Alter table',];$e["Rows"]=['Rows'.doc_link(['sql'=>'show-table-status.html','pgsql'=>'catalog-pg-class.html#CATALOG-PG-CLASS','oracle'=>'refrn/ALL_TABLES.html']),"select",'Select data',];if(support("comment"))$e["Comment"]=['Comment'.doc_link(['sql'=>'show-table-status.html','pgsql'=>'functions-info.html#FUNCTIONS-INFO-COMMENT-TABLE','cockroach'=>'comment-on']),];$e=adminer()->tablesColumns($e);$Ph=$e["Name"];unset($e["Name"]);echo'<th class="sticky"'.(!$C&&!preg_match('~^(sqlite|mongo)$~',JUSH)?" aria-sort='ascending'":'').'><a href="'.h(substr($oh,0,-1))."\">$Ph[0]</a>";$Ga=['Engine','Collation','Comment'];foreach($e
as$x=>$d)echo"<th".($C==$x?" aria-sort='".(in_array($x,$Ga)?"ascending":"descending")."'":"")."><a href='".h($oh)."order=$x'>$d[0]</a>";echo"<tbody>\n";if($C){uasort($Zm,function($ha,$Pa)use($C,$Ga){$I=($ha[$C]<$Pa[$C]?-1:($ha[$C]>$Pa[$C]?1:0));return(in_array($C,$Ga)?$I:-$I);});}$U=0;$Em=["Data_length"=>0,"Index_length"=>0,"Data_free"=>0];$s=0;foreach($Zm
as$B=>$Q){$Bo=($De?is_view($Q):$Q!==null&&!preg_match('~table|sequence~i',$Q));$Q=($De?$Q:['Engine'=>$Q]);$t="table-".($s++);echo'<tr><td class="hover">'.checkbox(($Bo?"views[]":"tables[]"),$B,in_array("$B",$an,true),"","","",$t),'<th class="sticky">'.($Ph[1]?"<a href='".h(ME."$Ph[1]=").url_escape($B)."' title='$Ph[2]' id='$t'>".h($B).'</a>':h($B));if($Bo&&!preg_match('~materialized~i',$Q['Engine'])){$pn='View';echo'<td colspan="'.(count($e)-($e["Rows"]?1:0)-($e["Comment"]?1:0)).'">'.(support("view")?"<a href='".h(ME)."view=".url_escape($B)."' title='".'Alter view'."'>$pn</a>":$pn);if($e["Rows"])echo"<td align='right'><a href='".h(ME)."select=".url_escape($B)."' title='".'Select data'."'>?</a>";if($e["Comment"])echo'<td>'.h($Q['Comment']);}else{if($De){foreach(array_keys($Em)as$x)$Em[$x]+=($Q["Engine"]!="InnoDB"||$x!="Data_free"?idx($Q,$x):0);}foreach($e
as$x=>$d){$t=" id='$x-".h($B)."'";echo($d[1]?"<td align='right'>".($x=="Index_length"&&$Q["invalid_index"]?"<span class='error'>INVALID</span> ":"")."<a href='".h(ME."$d[1]=").url_escape($B)."'$t title='$d[2]'>".format_status($Q,$x)."</a>":"<td$t>".h(idx($Q,$x,'?')).($x=="Comment"&&$Q["Error"]?" <span class='error'>".h($Q["Error"])."</span>":""));}$U++;}echo"\n";}echo"<tr><td class='hover'><th class='sticky'>".sprintf('%d in total',count($Zm)),($e["Engine"]?"<td>".h(JUSH=="sql"?get_val("SELECT @@default_storage_engine"):""):""),($e["Collation"]?"<td>".h(db_collation(DB,$Hb)):'');if($De&&function_exists('Adminer\db_status'))$Em=db_status();foreach($Em
as$x=>$Dm)echo($e[$x]?"<td align='right' id='sum-$x'>".($De?adminer()->formatSizeValue($Dm):""):"");echo"\n","</table>\n",($De?'':script("ajaxSetHtml('".js_escape(ME)."script=db');")),"</div>\n";if(!information_schema(DB)){$uo="<input type='submit' value='".'Vacuum'."'".on_help("VACUUM")."> ";$Oi="<input type='submit' name='optimize' value='".'Optimize'."'".on_help(JUSH=="sql"?"OPTIMIZE TABLE":"VACUUM ANALYZE")."> ";$gk=(JUSH=="sqlite"?$uo."<input type='submit' name='check' value='".'Check'."'".on_help("PRAGMA integrity_check")."> ":(JUSH=="pgsql"?$uo.$Oi:(JUSH=="mssql"?"<input type='submit' name='check' value='".'Check'."'".on_help("DBCC CHECKTABLE")."> ":(JUSH=="sql"?"<input type='submit' value='".'Analyze'."'".on_help("ANALYZE TABLE")."> ".$Oi."<input type='submit' name='check' value='".'Check'."'".on_help("CHECK TABLE")."> "."<input type='submit' name='repair' value='".'Repair'."'".on_help("REPAIR TABLE")."> ":"")))).(function_exists('Adminer\truncate_tables')?"<input type='submit' name='truncate' value='".'Truncate'."'".confirm().on_help(JUSH=="sqlite"?"DELETE":"TRUNCATE".(JUSH=="pgsql"?"":" TABLE"))."> ":"").(function_exists('Adminer\drop_tables')?"<input type='submit' name='drop' value='".'Drop'."'".confirm().on_help("DROP TABLE").">":"");echo($gk?"<div class='footer'><div>\n<fieldset><legend>".'Selected'." <span id='selected'></span></legend><div>$gk\n</div></fieldset>\n":"");$j=(support("scheme")?adminer()->schemas():adminer()->databases());if(count($j)!=1&&function_exists('Adminer\move_tables')){echo"<fieldset><legend>".'Move to another database'." <span id='selected3'></span></legend><div>";$k=(isset($_POST["target"])?$_POST["target"]:(support("scheme")?$_GET["ns"]:DB));echo($j?html_select("target",$j,$k):'<input name="target" value="'.h($k).'" autocapitalize="off">'),"</label> <input type='submit' name='move' value='".'Move'."'>",(support("copy")?" <input type='submit' name='copy' value='".'Copy'."'> ".checkbox("overwrite",1,$_POST["overwrite"],'overwrite'):""),"</div></fieldset>\n";}echo"<input type='hidden' name='all' value=''".on('click','countTables',$U).">\n",input_token(),"</div></div>\n";}echo"</form>\n",script("tableCheck();");}echo(function_exists('Adminer\alter_table')?"<p class='links hover'><a href='".h(ME)."create='>".'Create table'."</a>\n":''),(support("view")?"<a href='".h(ME)."view='>".'Create view'."</a>\n":""),"</div>\n";if(support("routine")){echo"<div>\n","<h3 id='routines'>".'Routines'."</h3>\n";$hl=routines();if($hl){echo"<table class='odds'>\n",'<thead><tr><th>'.'Name'.'<th>'.'Type'.'<th>'.'Return type'."<td class='hover'><tbody>\n";foreach($hl
as$s=>$J){$t="routine-$s";$B=($J["SPECIFIC_NAME"]==$J["ROUTINE_NAME"]?"":"&name=".url_escape($J["ROUTINE_NAME"]));echo'<tr>',"<th id='$t'><a href=\"".h(ME.($J["ROUTINE_TYPE"]!="PROCEDURE"?'callf=':'call=').url_escape($J["SPECIFIC_NAME"]).$B).'"'.' title="'.($J["DTD_IDENTIFIER"]=="trigger"?'Triggers':'Call').'">'.h($J["ROUTINE_NAME"]).'</a>','<td>'.h($J["ROUTINE_TYPE"]),'<td>'.h($J["DTD_IDENTIFIER"]),'<td class="hover"><a href="'.h(ME.($J["ROUTINE_TYPE"]!="PROCEDURE"?'function=':'procedure=').url_escape($J["SPECIFIC_NAME"]).$B).'"'." id='$t-alter' aria-labelledby='$t-alter $t'>".'Alter'."</a>";}echo"</table>\n";}echo'<p class="links hover">'.(support("procedure")?'<a href="'.h(ME).'procedure=">'.'Create procedure'.'</a>':'').'<a href="'.h(ME).'function=">'.'Create function'."</a>\n","</div>\n";}if(support("sequence")){echo"<div>\n","<h3 id='sequences'>".'Sequences'."</h3>\n";$Hl=get_vals("SELECT relname FROM pg_class WHERE relkind = 'S' AND relnamespace = ".driver()->nsOid." ORDER BY relname");if($Hl){echo"<table class='odds'>\n","<thead><tr><th>".'Name'."<tbody>\n";foreach($Hl
as$X)echo"<tr><th><a href='".h(ME)."sequence=".url_escape($X)."'>".h($X)."</a>\n";echo"</table>\n";}echo"<p class='links hover'><a href='".h(ME)."sequence='>".'Create sequence'."</a>\n","</div>\n";}if(support("type")){echo"<div>\n","<h3 id='user-types'>".'User types'."</h3>\n";$qo=types();if($qo){echo"<table class='odds'>\n","<thead><tr><th>".'Name'."<tbody>\n";foreach($qo
as$X)echo"<tr><th><a href='".h(ME)."type=".url_escape($X)."'>".h($X)."</a>\n";echo"</table>\n";}echo"<p class='links hover'><a href='".h(ME)."type='>".'Create type'."</a>\n","</div>\n";}if(support("event")){echo"<div>\n","<h3 id='events'>".'Events'."</h3>\n";$K=get_rows("SHOW EVENTS");if($K){echo"<table>\n","<thead><tr><th>".'Name'."<th>".'Schedule'."<th>".'Start'."<th>".'End'."<td class='hover'><tbody>\n";foreach($K
as$s=>$J){$t="event-$s";echo"<tr>","<th id='$t'>".h($J["Name"]),"<td>".($J["Execute at"]?'At given time'."<td>".h($J["Execute at"]):'Every'." ".h($J["Interval value"])." ".h($J["Interval field"])."<td>".h($J["Starts"])),"<td>".h($J["Ends"]),'<td class="hover"><a href="'.h(ME).'event='.url_escape($J["Name"])."\" id='$t-alter' aria-labelledby='$t-alter $t'>".'Alter'.'</a>';}echo"</table>\n";$Hd=get_val("SELECT @@event_scheduler");if($Hd&&$Hd!="ON")echo"<p class='error'><code class='jush-sqlset'>event_scheduler</code>: ".h($Hd)."\n";}echo'<p class="links hover"><a href="'.h(ME).'event=">'.'Create event'."</a>\n","</div>\n";}}elseif(support("extension")){$Td=get_rows("SELECT e.extname, e.extversion, n.nspname, obj_description(e.oid, 'pg_extension') AS comment
FROM pg_extension e
JOIN pg_namespace n ON n.oid = e.extnamespace
ORDER BY e.extname");if($Td){echo"<div>\n","<h3 id='extensions'>".'Extensions'."</h3>\n","<table class='odds'>\n","<thead><tr><th>".'Name'."<th>".'Version'."<th>".'Schema'."<th>".'Comment'."<tbody>\n";foreach($Td
as$J)echo"<tr><th><code class='jush-pgsqlext'>".h($J["extname"])."</code>","<td>".h($J["extversion"]),"<td><a href='".h(substr(ME,0,-1).url_escape($J["nspname"]))."'>".h($J["nspname"])."</a>","<td>".h($J["comment"]),"\n";echo"</table>\n","</div>\n";}}}}page_footer();