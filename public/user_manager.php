<?php
class User_manager
{    
    public function Register($username, $password)
    {
        if(!Connect_to_database());
        {
            return false;
        }

        if(!Is_user_in_database($username))
        {
            $hash_pass = Hash_password($password);

            $command = "INSERT INTO users(username, password) VALUES(${username},${hass_pass})";
            $result = mysql_query($command,$data_base);

            if(!result)
            {
                echo "Insert error: ".sql_error()."<br>";
                Dissconnect_from_database();
                return false;
            }

            $_SESSION["loged_user"] = $username;
            Dissconnect_from_database();
            return true;
        }
        else
        {
            echo "User already registered on site! <br>";
            Dissconnect_from_database();
            return false;
        }

    }

    public function Login($username, $password)
    {
        if(!Connect_to_database());
        {
            return false;
        }

        if(Is_user_in_database($username))
        {
            $hash_pass = Hash_password($password);

            $command = "SELECT password FROM users WHERE username = ${username}";
            $result = sql_query($command,$data_base);

            if(mysql_result($result,0,1) == $hash_pass)
            {   
                $_SESSION["loged_user"] = $username;
                Dissconnect_from_database();
                return true;
            }
            else
            {
                echo "Password is incorect! <br>";
                Dissconnect_from_database();
                return false;
            }
        }
        else
        {
            echo "User with this username does not exist! <br>";
            Dissconnect_from_database();
            return false;
        }
        
    }

    private function Hash_password($password)
    {
        $salt = substr($password,0,2);

        return crypt($salt,$username);
    }

    private function Is_user_in_database($username)
    {
        $command = "SELECT COUNT(*) FROM users WHERE username = ${username}";
        $result = mysql_query($command,$data_base);

        if(!result)
        {
            echo "Search error: ".sql_error()."<br>";
        }

        if(mysql_num_rows($result) != 0)
        {
            return true;
        }
        else
        {
            return false;
        }
    }

    private function Connect_to_database()
    {
        $config = require __DIR__ . '/../private/db_config.php';

        $host = $config['db_host'];
        $user = $config['db_user'];
        $pass = $config['db_pass'];
        $name = $config['db_name'];

        $data_base = mysql_connect("${host}","${user}","${pass}");        

        if(!data_base)
        {
            echo "Connection error! <br>";
            echo mysql_errno();
            echo "Warming: ".mysql_error();
            exit;
        }

        mysql_select_db("${name}",$data_base);
    }

    private function Dissconnect_from_database()
    {
        mysql_close($data_base);
    }

    private $data_base;
}

?>