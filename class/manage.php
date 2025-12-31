<?php
    class manage extends connect
    {
        public function dssp($id='')
        {
            if($id){
                $sql = "select * from field where id = '$id'";
            }
            else{
                $sql = "select * from field";
            }
            return $this->getdata($sql);
        }
    }
?>