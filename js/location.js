function getContent(element){
    const location= element.querySelector("td:nth-child(2)").textContent;
    const unid = element.querySelector("td:nth-child(3)").textContent;
    const oldLocation = document.querySelector("#oldLocation");
    const unidmodal = document.querySelector("#unidmodal");
    oldLocation.value=location;
    unidmodal.value=unid;
  console.log(unid);
}
document.addEventListener("DOMContentLoaded",()=>{
    const addnewlocation = document.querySelector("#addnewlocation");
    const alert = document.querySelector(".alert"); 
    const p = document.querySelector("#p"); 
    const removeLoaction = document.querySelector("#removeloaction"); 
    const oldLocation = document.querySelector("#oldLocation");
    const newLocation = document.querySelector("#newLocation");
    const tbody = document.querySelector("tbody");
    const saveChanges = document.querySelector("#saveChanges");
    const alertcontainer = document.querySelector("#alert-container");
    alertcontainer.style.display = 'none';
   //get all locations from database
   $.ajax({
    url:"../php/insert_database.php",
    method:"POST",
    data:{locationsSearch:true},
    success:function(data){
        let jsonarray = JSON.parse(data);
        console.log(jsonarray);
       let mapedArray = jsonarray.map((mapItems)=>{
        return `<tr>
                            <td>${mapItems.date_added}</td>
                            <td>${mapItems.location}</td>
                            <td style="display: none;">${mapItems.unid}</td>
                            <td><button class="btn btn-sm btn-info dropdown-toggle" id="ddd" data-bs-toggle="dropdown" aria-haspopup="true" ria-expanded="false">Action</button>
                               <div class="dropdown-menu" aria-labelledby="ddd">
                                <a class="dropdown-item" data-bs-toggle="modal" data-bs-target="#editLocation" id="edit" >Edit</a>
                                <a class="dropdown-item" data-bs-toggle="modal" data-bs-target="#removeLocation" id="removeLoaction">remove</a>
                               </div>
                            </td>
                        </tr>`;
       }).join("");
      
       //console.log(mapedArray);
       tbody.innerHTML=mapedArray;
       const editLocation = document.querySelectorAll("#edit");
       editLocation.forEach(function(btnEdit){
        btnEdit.addEventListener("click",(btn)=>{
            const element = btn.currentTarget.parentElement.parentElement.parentElement;
            getContent(element);

        });
       });
    }
   });
    addnewlocation.addEventListener("click",()=>{
        const locationValue = document.querySelector("#locationValue").value.trim(); 
        const locationerror = document.querySelector("#locationerror");
console.log(locationValue);
        if(locationValue){
            locationerror.textContent=" ";
            //call ajax
            $.ajax({
                url:"../php/insert_database.php",
                method:"post",
                data:{
                    location:true,
                    locationValue
                },
                success:function(data){
                    console.log(data);
                    if(data=="SUCCESS"){
                        alert.innerHTML="Location added";
                        alert.classList.add("show");
                        alertcontainer.style.display = 'block';
                        setTimeout(function(){
                            alert.classList.remove("show");
                            alertcontainer.style.display = 'none';
                        },1000);
                        setTimeout(function(){
                             window.location.reload();
                         },1500);
                    }else{
                        alert.innerHTML=data;
                        alert.classList.add("show");
                        alertcontainer.style.display = 'block';
                        setTimeout(function(){
                            alert.classList.remove("show");
                            alertcontainer.style.display = 'none';
                        },1000);
                    }
                },error:(error)=>{console.log(error);}
            });
        }else{
            locationerror.textContent="field is requires";
        }
        });
        //get the values in modal
        saveChanges.addEventListener("click",()=>{
            const oldLocation = document.querySelector("#oldLocation");
            const newLocation = document.querySelector("#newLocation").value;
            const unidmodal = document.querySelector("#unidmodal").value;
            console.log(unidmodal);
            if(!newLocation){
                console.log("empty new");
                p.innerHTML="new location required";
            }else{
                //update databade location
                $.ajax({
                    url:"../php/insert_database.php",
                    method:"POST",
                    data:{
                        unidmodal,
                        newLocation
                    },
                    success:function(data){
                        console.log(data)
                         if(data=='Changes saved'){
                            alert.innerHTML="Location added";
                            alert.classList.add("show");
                            alertcontainer.style.display = 'block';
                            setTimeout(function(){
                                alert.classList.remove("show");
                                alertcontainer.style.display = 'none';
                            },1000);
                            setTimeout(function(){
                                 window.location.reload();
                             },1500);
                         }else{
                            alert.innerHTML="Error occured";
                            alert.classList.add("show");
                            alertcontainer.style.display = 'block';
                            setTimeout(function(){
                                alert.classList.remove("show");
                                alertcontainer.style.display = 'none';
                            },1000);
                        
                         }
                    }
                });
            }
        })
       /* removeLoaction.addEventListener("click",()=>{
            $.ajax({

            });
        })*/
});