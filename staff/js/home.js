document.addEventListener("DOMContentLoaded",()=>{
    const totalHses = document.querySelector("#totalHses");
    const occupiedHse = document.querySelector("#occupiedHse");
    const vacantHse = document.querySelector("#vacantHse");
    const underMaintainance = document.querySelector("#underMaintainance");
    //query for houses total in each category 
    $.ajax({
        url:"../php/insert_database.php",
        method:"POST",
        data:{houseTotalQuery:true},
        success:function(data){
            let jsonData = JSON.parse(data); 
            //console.log(jsonData);
            totalHses.textContent = jsonData['totalhse'];
            occupiedHse.textContent = jsonData['occupiedhse'];
            vacantHse.textContent = jsonData['vacanthse'];
            underMaintainance.textContent = jsonData['hseundemaintainance'];
        }
    });
});