<?php

    class Select extends General
    {
        
        public $tablename;

        function __construct($tablename)
        {
            
            $this->tablename = $tablename;
            $this->connectToDB();
        }
        
        function getDataWhere($username , $password)
        {		
            $query = "SELECT * FROM $this->tablename WHERE username = \"$username\" AND password = \"$password\"";
            # if the select query succeded will return selected data else will throw exception7
            $sql = mysqli_query($this->cxn->handle, $query);
            if (!$sql){    
                throw new \Exception("Error : Can not display data ");
            }
            else{
                return $sql;
            }		
        }
        
        function getAllData()
        {			
            # select data in tablename in connected db 
            $query = "SELECT * FROM $this->tablename";

            # if the select query succeded will return selected data else will throw exception
            $sql = mysqli_query($this->cxn->handle, $query);
            if (!$sql){	
                throw new \Exception("Error : Can not display data ");
            }else{
                return $sql;
            }			
        }

     
        function getDataById($id)
        {		
            $query = "SELECT * FROM $this->tablename WHERE id = $id ";
            # if the select query succeded will return selected data else will throw exception7
            $sql = mysqli_query($this->cxn->handle, $query);
            if (!$sql){ 
                die($query);
               # throw new \Exception("Error : Can not display data ");
            }
            else{
                return $sql;
            }		
        }
        
        function getimageDataById($doc_id)
        {		
            $query = "SELECT * FROM $this->tablename WHERE id_activities = $doc_id ";
            # if the select query succeded will return selected data else will throw exception7
            $sql = mysqli_query($this->cxn->handle, $query);
            if (!$sql){ 
                die($query);
                ##throw new \Exception("Error : Can not display data ");
            }
            else{
                return $sql;
            }		
        }
        
        function getnewsDataById($news_id)
        {		
            $query = "SELECT * FROM $this->tablename WHERE id = $news_id ";
            # if the select query succeded will return selected data else will throw exception7
            $sql = mysqli_query($this->cxn->handle, $query);
            if (!$sql){ 
                throw new \Exception("Error : Can not display data ");
            }
            else{
                return $sql;
            }		
        }
        
        function getIncubDataById($incub_id)
        {		
            $query = "SELECT * FROM $this->tablename WHERE incub_id = $incub_id ";
            # if the select query succeded will return selected data else will throw exception7
            $sql = mysqli_query($this->cxn->handle, $query);
            if (!$sql){ 
                throw new \Exception("Error : Can not display data ");
            }
            else{
                return $sql;
            }		
        }
        
        function getactivitiesDataById($activities_id)
        {		
            $query = "SELECT * FROM $this->tablename WHERE activities_id = $activities_id ";
            # if the select query succeded will return selected data else will throw exception7
            $sql = mysqli_query($this->cxn->handle, $query);
            if (!$sql){ 
                throw new \Exception("Error : Can not display data ");
            }
            else{
                return $sql;
            }		
        }
		
        
        function getCareDataById($care_id)
        {		
            $query = "SELECT * FROM $this->tablename WHERE care_id = $care_id ";
            # if the select query succeded will return selected data else will throw exception7
            $sql = mysqli_query($this->cxn->handle, $query);
            if (!$sql){ 
                throw new \Exception("Error : Can not display data ");
            }
            else{
                return $sql;
            }		
        }
        
        function getLabsDataById($labs_id)
        {		
            $query = "SELECT * FROM $this->tablename WHERE lab_id = $labs_id ";
            # if the select query succeded will return selected data else will throw exception7
            $sql = mysqli_query($this->cxn->handle, $query);
            if (!$sql){ 
                throw new \Exception("Error : Can not display data ");
            }
            else{
                return $sql;
            }		
        }
        
        function getCenterDataById($center_id)
        {		
            $query = "SELECT * FROM $this->tablename WHERE center_id = $center_id ";
            # if the select query succeded will return selected data else will throw exception7
            $sql = mysqli_query($this->cxn->handle, $query);
            if (!$sql){ 
                throw new \Exception("Error : Can not display data ");
            }
            else{
                return $sql;
            }		
        }
        #get name
        
        
        function getHosDataById($hos_id)
        {		
            $query = "SELECT * FROM $this->tablename WHERE hos_id = $hos_id ";
            # if the select query succeded will return selected data else will throw exception7
            $sql = mysqli_query($this->cxn->handle, $query);
            if (!$sql){ 
                throw new \Exception("Error : Can not display data ");
            }
            else{
                return $sql;
            }		
        }
        
        function getHosDocsDataById($doctor_id)
        {		
            $query = "SELECT * FROM $this->tablename WHERE doctor_id = $doctor_id ";
            # if the select query succeded will return selected data else will throw exception7
            $sql = mysqli_query($this->cxn->handle, $query);
            if (!$sql){ 
                throw new \Exception("Error : Can not display data ");
            }
            else{
                return $sql;
            }		
        }
    }	