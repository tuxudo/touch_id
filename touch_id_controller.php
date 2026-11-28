<?php
/**
 * touch_id module class
 *
 * @package munkireport
 * @author tuxudo
 **/
class Touch_id_controller extends Module_controller
{
    /*** Protect methods with auth! ****/
    public function __construct()
    {
        // Store module path
        $this->module_path = dirname(__FILE__);
    }

    /**
    * Default method
    *
    * @author AvB
    **/
    public function index()
    {
        echo "You've loaded the touch_id module!";
    }

    /**
     * Get fingerprints for fingerprints widget
     *
     * @author tuxudo
     **/
    public function get_touch_id_fingerprints()
    {
        $sql = "SELECT COUNT(CASE WHEN `fingerprints` <> 'No fingerprints' AND `fingerprints` IS NOT NULL THEN 1 END) AS 'yes',
                    COUNT(CASE WHEN `fingerprints` = 'No fingerprints' OR `fingerprints` IS NULL THEN 1 END) AS 'no'
                    FROM touch_id
                    LEFT JOIN reportdata USING (serial_number)
                    WHERE ".get_machine_group_filter('');

        $out = [];
        $queryobj = new Touch_id_model();
        foreach($queryobj->query($sql)[0] as $label => $value){
                $out[] = ['label' => $label, 'count' => $value];
        }

        jsonView($out);
    }

    /**
     * Get data for button widget
     *
     * @return void
     * @author tuxudo
     **/
    public function get_button_widget($column)
    {
        // Enhanced input validation - column names are lowercase with underscores
        $column = preg_replace("/[^a-z0-9_]/", '', strtolower($column));
        
        // Whitelist allowed columns to prevent column injection (based on actual database columns)
        $allowed_columns = [
            'enabled', 'unlock', 'match_timeout', 'passcode_input_timeout'
        ];
        
        if (!in_array($column, $allowed_columns) || empty($column)) {
            jsonView(['error' => "Column '$column' not allowed"], 400);
            return;
        }

        // Safe to use column name since it's whitelisted
        $sql = "SELECT COUNT(CASE WHEN `$column` = '1' THEN 1 END) AS 'yes',
                    COUNT(CASE WHEN `$column` = '0' THEN 1 END) AS 'no'
                    FROM touch_id
                    LEFT JOIN reportdata USING (serial_number)
                    WHERE ".get_machine_group_filter('');

        $out = [];
        $queryobj = new Touch_id_model();
        foreach($queryobj->query($sql)[0] as $label => $value){
                $out[] = ['label' => $label, 'count' => $value];
        }

        jsonView($out);
    }

    /**
    * Retrieve data in json format
    *
    * @return void
    * @author tuxudo
    **/
    public function get_tab_data($serial_number = '')
    {
        // Sanitize input like Mosyle module
        $serial_number = preg_replace("/[^A-Za-z0-9_\-]+/", '', $serial_number);
        
        if (empty($serial_number)) {
            jsonView(['error' => 'Invalid serial number'], 400);
            return;
        }

        // Add authorization check like Mosyle module
        if (!authorized_for_serial($serial_number)) {
            jsonView(['error' => 'Unauthorized access to device data'], 403);
            return;
        }

        // Use parameterized query to prevent SQL injection
        $sql = "SELECT `enabled`, `unlock`, `timeout`, `match_timeout`, `passcode_input_timeout`, `fingerprints`
                        FROM touch_id 
                        WHERE serial_number = ?";

        $obj = new View();
        $queryobj = new Touch_id_model();
        $touch_id_tab_data = $queryobj->query($sql, [$serial_number]);
        if (array_key_exists(0, $touch_id_tab_data)){
            $obj->view('json', array('msg' => current(array('msg' => $touch_id_tab_data[0]))));
        }
    }
} // End class Touch_id_controller