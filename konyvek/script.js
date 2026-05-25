function kereses(){

    let cim = document.getElementById("cim").value;
    let szerzo = document.getElementById("szerzo").value;

    let url = "";

    if(cim != ""){
        url = "http://localhost/api/konyvek/?cim=" + cim;
    }
    else if(szerzo != ""){
        url = "http://localhost/api/konyvek/?szerzo=" + szerzo;
    }
    else{
        document.getElementById("eredmeny").innerHTML =
        "Adj meg adatot!";
        return;
    }

    fetch(url)

    .then(response => response.json())

    .then(adat => {

        if(adat.hiba){

            document.getElementById("eredmeny").innerHTML =
            adat.hiba;

        }
        else{

            document.getElementById("eredmeny").innerHTML =
            adat[0].cim + "<br>" +
            adat[0].szerzo + "<br>" +
            adat[0].ev + "<br>" +
            adat[0].mufaj;

        }

    });

}