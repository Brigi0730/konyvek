<?php
header("Content-Type: application/json; charset=utf-8");
$conn = mysqli_connect("localhost", "root", "", "konyvek");
if(!$conn){
    echo json_encode(["hiba"=>"Adatbázis nem található"], JSON_UNESCAPED_UNICODE);
    exit();
}

if(isset($_GET["cim"]))
    {
        $cim = $_GET["cim"];
        $tabla = mysqli_query($conn, "SELECT * FROM konyvek
                                    WHERE cim LIKE '%$cim%'");
        $eredmeny = [];

        while($sor = mysqli_fetch_assoc($tabla))
            {
                $eredmeny [] = $sor;
            }
        if(count($eredmeny)>0)
            {
                echo json_encode($eredmeny, JSON_UNESCAPED_UNICODE);
            }
        else
            {
                echo json_encode(["hiba" => "nincs találat"]);
            }
    }
elseif(isset($_GET["szerzo"]))
    {
        $szerzo = $_GET["szezo"];
        $tabla = mysqli_query($conn, "SELECT * FROM konyvek
                            WHERE szerzo LIKE '%$szerzo%'");
        $eredmeny = [];

        while ($sor = mysqli_fetch_assoc($tabla))
            {
                $eredmeny [] = $sor;
            }
        if(count($eredmeny)>0)
            {
                echo json_encode($eredmeny, JSON_UNESCAPED_UNICODE);
            }
        else
            {
     
        echo json_encode(["hiba"=>"nincs találat"], JSON_UNESCAPED_UNICODE);
            }
    }
else
        {
            echo json_encode([
                "minta1" => "/?cim=Egri csillagok",
                "minta2" => "/?szerzo=Molnár Ferenc"

            ], JSON_UNESCAPED_UNICODE);
        }
?>
    