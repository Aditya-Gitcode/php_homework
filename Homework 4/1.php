<?php
$demo='file.txt';

//read
function reading($demo){
    if(file_exists($demo)){
        $data=file_get_Contents($demo);
        echo $data;
    }
}
reading($demo);

//write
function writing($demo,$name,$grade){
     $data = "Name: $name Grade: $grade\n";
    file_put_contents($demo, array($name, $grade));
    echo $data;

}
writing($demo, 'Aryan','B');

//append
function append($demo,$name,$grade){
     $data = "Name: $name Grade: $grade\n";
    file_put_contents($demo, array($name,$grade), FILE_APPEND);
    echo $data;

}
writing($demo, 'Adi','A');

//delete
function delete($demo){
    if (file_exists($demo)) {
        unlink($demo);
        echo "Data Deleted";
    }else{
    echo "File Not Found";
    }
}
delete($demo);
?>