<?php
if($mysqli_query){
    echo "<script>alert('Registro salvo com sucesso!');</script>";
}else{
    echo"<script>alert('Erro ;(');</script>";
}