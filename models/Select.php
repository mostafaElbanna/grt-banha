<?php

    class Select extends General
    {
        
        public $tablename;

        function __construct($tablename)
        {
            
            $this->tablename = $tablename;
            $this->connectToDB();
        }
        
       function getDataByName($Name)
       {		
           $query = "SELECT * FROM $this->tablename WHERE activities_name LIKE '%$Name%'";
         # if the select query succeded will return selected data else will throw exception7
          $sql = mysqli_query($this->cxn->handle, $query);
          if (!$sql){ 
              die($query);
                throw new \Exception("Error : Can not display data ");
           }
           else{
                #die($query);
               return $sql;
          }		
       }
//        function getDataByIncubName($incubName)
//        {		
//            $query = "SELECT * FROM $this->tablename WHERE incub_name LIKE '%$incubName%'";
//            # if the select query succeded will return selected data else will throw exception7
//            $sql = mysqli_query($this->cxn->handle, $query);
//            if (!$sql){ 
//                die($query);
//                throw new \Exception("Error : Can not display data ");
//            }
//            else{
//                #die($query);
//                return $sql;
//            }		
//        }
//        
//        function getDataByBloodName($bloodName)
//        {		
//            $query = "SELECT * FROM $this->tablename WHERE blood_name LIKE '%$bloodName%'";
//            # if the select query succeded will return selected data else will throw exception7
//            $sql = mysqli_query($this->cxn->handle, $query);
//            if (!$sql){ 
//                die($query);
//                throw new \Exception("Error : Can not display data ");
//            }
//            else{
//                #die($query);
//                return $sql;
//            }		
//        }
//        
//        function getDataByCareName($careName)
//        {		
//            $query = "SELECT * FROM $this->tablename WHERE care_name LIKE '%$careName%'";
//            # if the select query succeded will return selected data else will throw exception7
//            $sql = mysqli_query($this->cxn->handle, $query);
//            if (!$sql){ 
//                die($query);
//                throw new \Exception("Error : Can not display data ");
//            }
//            else{
//                #die($query);
//                return $sql;
//            }		
//        }
//        
//        function getDataByLabName($labName)
//        {		
//            $query = "SELECT * FROM $this->tablename WHERE lab_name LIKE '%$labName%'";
//            # if the select query succeded will return selected data else will throw exception7
//            $sql = mysqli_query($this->cxn->handle, $query);
//            if (!$sql){ 
//                die($query);
//                throw new \Exception("Error : Can not display data ");
//            }
//            else{
//                #die($query);
//                return $sql;
//            }		
//        }
//        
//        function getDataByDocName($docName)
//        {		
//            $query = "SELECT * FROM $this->tablename WHERE doc_name LIKE '%$docName%'";
//            # if the select query succeded will return selected data else will throw exception7
//            $sql = mysqli_query($this->cxn->handle, $query);
//            if (!$sql){ 
//                die($query);
//                throw new \Exception("Error : Can not display data ");
//            }
//            else{
//                #die($query);
//                return $sql;
//            }		
//        }
//        function getDataByHosName($hosName)
//        {		
//            $query = "SELECT * FROM $this->tablename WHERE hos_name LIKE '%$hosName%'";
//            # if the select query succeded will return selected data else will throw exception7
//            $sql = mysqli_query($this->cxn->handle, $query);
//            if (!$sql){ 
//                die($query);
//                throw new \Exception("Error : Can not display data ");
//            }
//            else{
//                #die($query);
//                return $sql;
//            }		
//        }
//        
//        function getDataByCenterName($centerName)
//        {		
//            $query = "SELECT * FROM $this->tablename WHERE center_name LIKE '%$centerName%'";
//            # if the select query succeded will return selected data else will throw exception7
//            $sql = mysqli_query($this->cxn->handle, $query);
//            if (!$sql){ 
//                die($query);
//                throw new \Exception("Error : Can not display data ");
//            }
//            else{
//                #die($query);
//                return $sql;
//            }		
//        }
//        
//        function getDataByDocLocAndName($docLoc , $docName)
//        {		
//            $query = "SELECT * FROM $this->tablename WHERE doc_loc = '$docLoc' AND doc_name LIKE '%$docName%'";
//            # if the select query succeded will return selected data else will throw exception7
//            $sql = mysqli_query($this->cxn->handle, $query);
//            if (!$sql){ 
//                die($query);
//                throw new \Exception("Error : Can not display data ");
//            }
//            else{
//                #die($query);
//                return $sql;
//            }		
//        }
//        function getDataByHosLocAndName($hosLoc , $hosName)
//        {		
//            $query = "SELECT * FROM $this->tablename WHERE hos_loc = '$hosLoc' AND hos_name LIKE '%$hosName%'";
//            # if the select query succeded will return selected data else will throw exception7
//            $sql = mysqli_query($this->cxn->handle, $query);
//            if (!$sql){ 
//                die($query);
//                throw new \Exception("Error : Can not display data ");
//            }
//            else{
//                #die($query);
//                return $sql;
//            }		
//        }
//        
//        function getDataByPharmaLocAndName($pharmaLoc , $pharmaName)
//        {		
//            $query = "SELECT * FROM $this->tablename WHERE pharma_loc = '$pharmaLoc' AND pharma_name LIKE '%$pharmaName%'";
//            # if the select query succeded will return selected data else will throw exception7
//            $sql = mysqli_query($this->cxn->handle, $query);
//            if (!$sql){ 
//                die($query);
//                throw new \Exception("Error : Can not display data ");
//            }
//            else{
//                return $sql;
//            }		
//        }
//        
//        
//        function getDataByIncubLocAndName($incubLoc , $incubName)
//        {		
//            $query = "SELECT * FROM $this->tablename WHERE incub_loc = '$incubLoc' AND incub_name LIKE '%$incubName%'";
//            # if the select query succeded will return selected data else will throw exception7
//            $sql = mysqli_query($this->cxn->handle, $query);
//            if (!$sql){ 
//                die($query);
//                throw new \Exception("Error : Can not display data ");
//            }
//            else{
//                return $sql;
//            }		
//        }
//        
//        function getDataByBloodLocAndName($bloodLoc , $bloodName)
//        {		
//            $query = "SELECT * FROM $this->tablename WHERE blood_loc = '$bloodLoc' AND blood_name LIKE '%$bloodName%'";
//            # if the select query succeded will return selected data else will throw exception7
//            $sql = mysqli_query($this->cxn->handle, $query);
//            if (!$sql){ 
//                die($query);
//                throw new \Exception("Error : Can not display data ");
//            }
//            else{
//                return $sql;
//            }		
//        }
//        function getDataByCareLocAndName($careLoc , $careName)
//        {		
//            $query = "SELECT * FROM $this->tablename WHERE care_loc = '$careLoc' AND care_name LIKE '%$careName%'";
//            # if the select query succeded will return selected data else will throw exception7
//            $sql = mysqli_query($this->cxn->handle, $query);
//            if (!$sql){ 
//                die($query);
//                throw new \Exception("Error : Can not display data ");
//            }
//            else{
//                return $sql;
//            }		
//        }
//        
//        function getDataByLabLocAndName($labLoc , $labName)
//        {		
//            $query = "SELECT * FROM $this->tablename WHERE labs_loc = '$labLoc' AND lab_name LIKE '%$labName%'";
//            # if the select query succeded will return selected data else will throw exception7
//            $sql = mysqli_query($this->cxn->handle, $query);
//            if (!$sql){ 
//                die($query);
//                throw new \Exception("Error : Can not display data ");
//            }
//            else{
//                return $sql;
//            }		
//        }
//        function getDataByCenterLocAndName($centerLoc , $centerName)
//        {		
//            $query = "SELECT * FROM $this->tablename WHERE center_loc = '$centerLoc' AND center_name LIKE '%$centerName%'";
//            # if the select query succeded will return selected data else will throw exception7
//            $sql = mysqli_query($this->cxn->handle, $query);
//            if (!$sql){ 
//                die($query);
//                throw new \Exception("Error : Can not display data ");
//            }
//            else{
//                return $sql;
//            }		
//        }
//        
//        function getDataByDocLocAndSpe($docLoc , $docSpe)
//        {		
//            $query = "SELECT * FROM $this->tablename WHERE doc_loc = '$docLoc' AND doc_specialization = '$docSpe'";
//            # if the select query succeded will return selected data else will throw exception7
//            $sql = mysqli_query($this->cxn->handle, $query);
//            if (!$sql){ 
//                die($query);
//                throw new \Exception("Error : Can not display data ");
//            }
//            else{
//                #die($query);
//                return $sql;
//            }		
//        }
//        function getDataByHosLocAndSpe($hosLoc , $hosSpe)
//        {		
//            $query = "SELECT * FROM $this->tablename WHERE hos_loc = '$hosLoc' AND hos_type = '$hosSpe'";
//            # if the select query succeded will return selected data else will throw exception7
//            $sql = mysqli_query($this->cxn->handle, $query);
//            if (!$sql){ 
//                die($query);
//                throw new \Exception("Error : Can not display data ");
//            }
//            else{
//                #die($query);
//                return $sql;
//            }		
//        }
//        function getDataByCenterLocAndSpe($centerLoc , $centerSpe)
//        {		
//            $query = "SELECT * FROM $this->tablename WHERE center_loc = '$centerLoc' AND center_type = '$centerSpe'";
//            # if the select query succeded will return selected data else will throw exception7
//            $sql = mysqli_query($this->cxn->handle, $query);
//            if (!$sql){ 
//                die($query);
//                throw new \Exception("Error : Can not display data ");
//            }
//            else{
//                #die($query);
//                return $sql;
//            }		
//        }
//        
//        function getDataByDocLocAndSpeAndName($docLoc , $docSpe , $docName)
//        {		
//            $query = "SELECT * FROM $this->tablename WHERE doc_loc = '$docLoc' AND doc_specialization = '$docSpe' AND doc_name LIKE '%$docName%'";
//            # if the select query succeded will return selected data else will throw exception7
//            $sql = mysqli_query($this->cxn->handle, $query);
//            if (!$sql){ 
//                die($query);
//                throw new \Exception("Error : Can not display data ");
//            }
//            else{
//                #die($query);
//                return $sql;
//            }		
//        }
//        function getDataByHosLocAndSpeAndName($hosLoc , $hosSpe , $hosName)
//        {		
//            $query = "SELECT * FROM $this->tablename WHERE hos_loc = '$hosLoc' AND hos_type = '$hosSpe' AND hos_name LIKE '%$hosName%'";
//            # if the select query succeded will return selected data else will throw exception7
//            $sql = mysqli_query($this->cxn->handle, $query);
//            if (!$sql){ 
//                die($query);
//                throw new \Exception("Error : Can not display data ");
//            }
//            else{
//                #die($query);
//                return $sql;
//            }		
//        }
//        
//        function getDataByCenterLocAndSpeAndName($centerLoc , $centerSpe , $centerName)
//        {		
//            $query = "SELECT * FROM $this->tablename WHERE center_loc = '$centerLoc' AND center_type = '$centerSpe' AND center_name LIKE '%$centerName%'";
//            # if the select query succeded will return selected data else will throw exception7
//            $sql = mysqli_query($this->cxn->handle, $query);
//            if (!$sql){ 
//                die($query);
//                throw new \Exception("Error : Can not display data ");
//            }
//            else{
//                #die($query);
//                return $sql;
//            }		
//        }
//
//        function getDataByDocSpe($docSpe)
//        {		
//            $query = "SELECT * FROM $this->tablename WHERE doc_specialization = '$docSpe' ";
//            # if the select query succeded will return selected data else will throw exception7
//            $sql = mysqli_query($this->cxn->handle, $query);
//            if (!$sql){ 
//                die($query);
//                throw new \Exception("Error : Can not display data ");
//            }
//            else{
//                #die($query);
//                return $sql;
//            }		
//        }
//        function getDataByHosSpe($hosSpe)
//        {		
//            $query = "SELECT * FROM $this->tablename WHERE hos_type = '$hosSpe' ";
//            # if the select query succeded will return selected data else will throw exception7
//            $sql = mysqli_query($this->cxn->handle, $query);
//            if (!$sql){ 
//                die($query);
//                throw new \Exception("Error : Can not display data ");
//            }
//            else{
//                #die($query);
//                return $sql;
//            }		
//        }
//        
//        function getDataByCenterSpe($centerSpe)
//        {		
//            $query = "SELECT * FROM $this->tablename WHERE center_type = '$centerSpe' ";
//            # if the select query succeded will return selected data else will throw exception7
//            $sql = mysqli_query($this->cxn->handle, $query);
//            if (!$sql){ 
//                die($query);
//                throw new \Exception("Error : Can not display data ");
//            }
//            else{
//                #die($query);
//                return $sql;
//            }		
//        }
//        
//        function getDataByDocSpeAndDocName($docSpe , $docName)
//        {		
//            $query = "SELECT * FROM $this->tablename WHERE doc_specialization = '$docSpe' And doc_name LIKE '%$docName%' ";
//            # if the select query succeded will return selected data else will throw exception7
//            $sql = mysqli_query($this->cxn->handle, $query);
//            if (!$sql){ 
//                die($query);
//                throw new \Exception("Error : Can not display data ");
//            }
//            else{
//                #die($query);
//                return $sql;
//            }		
//        }
//        
//        function getDataByHosSpeAndHosName($hosSpe , $hosName)
//        {		
//            $query = "SELECT * FROM $this->tablename WHERE hos_type = '$hosSpe' And hos_name LIKE '%$hosName%' ";
//            # if the select query succeded will return selected data else will throw exception7
//            $sql = mysqli_query($this->cxn->handle, $query);
//            if (!$sql){ 
//                die($query);
//                throw new \Exception("Error : Can not display data ");
//            }
//            else{
//                #die($query);
//                return $sql;
//            }		
//        }
//        
//        function getDataByCenterSpeAndDocName($centerSpe , $centerName)
//        {		
//            $query = "SELECT * FROM $this->tablename WHERE center_type = '$centerSpe' And center_name LIKE '%$centerName%' ";
//            # if the select query succeded will return selected data else will throw exception7
//            $sql = mysqli_query($this->cxn->handle, $query);
//            if (!$sql){ 
//                die($query);
//                throw new \Exception("Error : Can not display data ");
//            }
//            else{
//                #die($query);
//                return $sql;
//            }		
//        }
//        function getHosDocsByDeptAndHos($dept , $hospital)
//        {		
//            $query = "SELECT * FROM $this->tablename WHERE doctor_hos = '$hospital' AND doctor_specific = '".trim($dept)."'";
//            # if the select query succeded will return selected data else will throw exception7
//            $sql = mysqli_query($this->cxn->handle, $query);
//            if (!$sql){ 
//                die($query);
//                throw new \Exception("Error : Can not display data ");
//            }
//            else{
//                //die($query);
//                return $sql;
//            }		
//        }
//        
//        function getDataByDocLoc($docLoc)
//        {		
//            $query = "SELECT * FROM $this->tablename WHERE doc_loc = '$docLoc'";
//            # if the select query succeded will return selected data else will throw exception7
//            $sql = mysqli_query($this->cxn->handle, $query);
//            if (!$sql){ 
//                die($query);
//                throw new \Exception("Error : Can not display data ");
//            }
//            else{
//                #die($query);
//                return $sql;
//            }		
//        }
//        
//        function getDataByHosLoc($hosLoc)
//        {		
//            $query = "SELECT * FROM $this->tablename WHERE hos_loc = '$hosLoc'";
//            # if the select query succeded will return selected data else will throw exception7
//            $sql = mysqli_query($this->cxn->handle, $query);
//            if (!$sql){ 
//                die($query);
//                throw new \Exception("Error : Can not display data ");
//            }
//            else{
//                #die($query);
//                return $sql;
//            }		
//        }
//        
//        function getDataByPharmaLoc($pharmaLoc)
//        {		
//            $query = "SELECT * FROM $this->tablename WHERE pharma_loc = '$pharmaLoc'";
//            # if the select query succeded will return selected data else will throw exception7
//            $sql = mysqli_query($this->cxn->handle, $query);
//            if (!$sql){ 
//                die($query);
//                throw new \Exception("Error : Can not display data ");
//            }
//            else{
//                #die($query);
//                return $sql;
//            }		
//        }
//        
//        function getDataByIncubLoc($incubLoc)
//        {		
//            $query = "SELECT * FROM $this->tablename WHERE incub_loc = '$incubLoc'";
//            # if the select query succeded will return selected data else will throw exception7
//            $sql = mysqli_query($this->cxn->handle, $query);
//            if (!$sql){ 
//                die($query);
//                throw new \Exception("Error : Can not display data ");
//            }
//            else{
//                #die($query);
//                return $sql;
//            }		
//        }
//        
//        function getDataByBloodLoc($bloodLoc)
//        {		
//            $query = "SELECT * FROM $this->tablename WHERE blood_loc = '$bloodLoc'";
//            # if the select query succeded will return selected data else will throw exception7
//            $sql = mysqli_query($this->cxn->handle, $query);
//            if (!$sql){ 
//                die($query);
//                throw new \Exception("Error : Can not display data ");
//            }
//            else{
//                #die($query);
//                return $sql;
//            }		
//        }
//        
//        function getDataByCareLoc($careLoc)
//        {		
//            $query = "SELECT * FROM $this->tablename WHERE care_loc = '$careLoc'";
//            # if the select query succeded will return selected data else will throw exception7
//            $sql = mysqli_query($this->cxn->handle, $query);
//            if (!$sql){ 
//                die($query);
//                throw new \Exception("Error : Can not display data ");
//            }
//            else{
//                #die($query);
//                return $sql;
//            }		
//        }
//        
//        function getDataByLabLoc($labLoc)
//        {		
//            $query = "SELECT * FROM $this->tablename WHERE labs_loc = '$labLoc'";
//            # if the select query succeded will return selected data else will throw exception7
//            $sql = mysqli_query($this->cxn->handle, $query);
//            if (!$sql){ 
//                die($query);
//                throw new \Exception("Error : Can not display data ");
//            }
//            else{
//                #die($query);
//                return $sql;
//            }		
//        }
//        function getDataByCenterLoc($centerLoc)
//        {		
//            $query = "SELECT * FROM $this->tablename WHERE center_loc = '$centerLoc'";
//            # if the select query succeded will return selected data else will throw exception7
//            $sql = mysqli_query($this->cxn->handle, $query);
//            if (!$sql){ 
//                die($query);
//                throw new \Exception("Error : Can not display data ");
//            }
//            else{
//                #die($query);
//                return $sql;
//            }		
//        }
        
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
            $query = "SELECT * FROM $this->tablename WHERE id_activities = $id ";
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
         function activaties($id)
        {		
            $query = "SELECT * FROM $this->tablename WHERE activities_id = $id ";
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
        
        
    }	