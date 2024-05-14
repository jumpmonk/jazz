<?php # require_once $_SERVER['DOCUMENT_ROOT'].'/code/Config.php' ?>

<?php

class DB {

    protected function dbConnect() {

        $config = new Config();

    	$db = new mysqli(
            "$config->db_host",
            getenv("jazz_db_user"),
            getenv("jazz_db_pw"),
            "$config->db_name",
            "$config->db_port"
        );

        if($db->connect_errno > 0){
            die('Unable to connect to database [' . $db->connect_error . ']');
        }

        return($db);
    }

    /*
     * raw sql methods - see below for prepared statements with bind params
     */

    function getRowsBySql($sql) {
        $db = $this->dbConnect();
        $res = $db->query($sql);

        $rows = array();
        while($row = $res->fetch_assoc()){
            $rows[] = $row;
        }

        $res->free();
        $db->close();
        return $rows;
    }

    protected function getRowBySql($sql) {
        $rows = $this->getRowsBySql($sql);
        return $rows[0];
    }

    protected function insertBySql($sql) {
        $db = $this->dbConnect();
        $res = $db->query($sql);
        $id = $db->insert_id;
        $db->close();
        return $id;
    }

    protected function updateBySql($sql) {
        $db = $this->dbConnect();
        $res = $db->query($sql);
        $db->close();
        return;
    }


    /*
     * prepared statement w/bind params methods
     */

    public function makeValuesReferenced($arr){
        $refs = array();
        foreach($arr as $key => $value) $refs[$key] = &$arr[$key];
        return $refs;
    }

    function getRowWithBindParams($sql, $bind_params) {
        $db = $this->dbConnect();
        $stmt = $db->prepare($sql);
        call_user_func_array(array($stmt, 'bind_param'), $this->makeValuesReferenced($bind_params));
        $stmt->execute();
        $res = $stmt->get_result();
        $row = $res->fetch_assoc();
        $stmt->close();
        $db->close();
        return $row;
    }

    function getRowsWithBindParams($sql, $bind_params) {
        $db = $this->dbConnect();
        $stmt = $db->prepare($sql);
        call_user_func_array(array($stmt, 'bind_param'), $this->makeValuesReferenced($bind_params));
        $stmt->execute();
        $res = $stmt->get_result();
        $rows = $res->fetch_all($resulttype = MYSQLI_ASSOC);
        $stmt->close();
        $db->close();
        return $rows;
    }


    function insertWithBindParams($sql, $bind_params) {
        $db = $this->dbConnect();
        $stmt = $db->prepare($sql);
        call_user_func_array(array($stmt, 'bind_param'), $this->makeValuesReferenced($bind_params));
        $stmt->execute();
        $res = $stmt->get_result();
        $id = $db->insert_id;
        $stmt->close();
        $db->close();
        return $id;
    }

    function updateWithBindParams($sql, $bind_params) {
        $db = $this->dbConnect();
        $stmt = $db->prepare($sql);
        call_user_func_array(array($stmt, 'bind_param'), $this->makeValuesReferenced($bind_params));
        $stmt->execute();
        $res = $stmt->get_result();
        $stmt->close();
        $db->close();
    }

    function deleteWithBindParams($sql, $bind_params) {
        $db = $this->dbConnect();
        $stmt = $db->prepare($sql);
        call_user_func_array(array($stmt, 'bind_param'), $this->makeValuesReferenced($bind_params));
        $stmt->execute();
        $res = $stmt->get_result();
        $stmt->close();
        $db->close();
    }

    # should be protected but need to resolve class inheritance and privacy of db data
    function getRowById ($table_name, $primary_key, $id) {
        $sql = "select * from $table_name where $primary_key = ?";
        $bind_params = array('i', $id);
        $row = $this->getRowWithBindParams($sql, $bind_params);
        return $row;
    }

}


?>
