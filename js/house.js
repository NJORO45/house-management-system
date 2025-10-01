function getContent(element){
  const unid= element.querySelector("td:nth-child(6)").textContent;
  const hsenumber = element.querySelector("td:nth-child(2)").textContent;
  const status = element.querySelector("td:nth-child(4)").textContent;
  const parenttd = element.querySelector("td:nth-child(5)");
  const tenantunid = parenttd.querySelector("input").value;
 
  return [unid,hsenumber,status,tenantunid];
}
document.addEventListener("DOMContentLoaded", function() {
    const dropdown = document.querySelector(".dropdown-container");
    const addHouses = document.querySelector("#addHouses");
    const selected = dropdown.querySelector(".dropdown-selected");
    const list = dropdown.querySelector(".dropdown-list");
    const houseError = document.querySelector("#houseError");
    const locationError = document.querySelector("#locationError");
    const alert = document.querySelector(".alert");
    const alertcontainer = document.querySelector("#alert-containerthis");
    const tbody = document.querySelector("tbody");
    const vacantSubmition = document.querySelector("#vacantSubmition");
    const houseUndermaintainance = document.querySelector("#houseUndermaintainance");
    const removeHouse = document.querySelector("#removeHouse");
    const selectdiv = document.querySelectorAll(".selectdiv");
 const selectlocation = document.querySelector("#selectlocation");
 const selecthouses = document.querySelector("#selecthouses");
 const searchbtn = document.querySelector("#searchbtn");

    var hseUnid ='';
    var hseN = '';
    var datavalue='';
    var housedatavalue = '';
    var idvalue='';
    var houseDdata='';
    //get data for house location and status
    $.ajax({
        url: "../php/insert_database.php",
        method: "POST",
        data: { houseData: true },
        success:function(data){
             houseDdata=JSON.parse(data);
            console.log(houseDdata);
            let maped = houseDdata.map(function(items){
                return ` <tr>
                            <td>12/10/2024</td>
                            <td>${items.house}</td>
                            <td>${items.location}</td>
                            <td>${items.status}</td>
                            <td> <input value="${items.tenantUnid}" hidden/></td>
                            <td style="display: none;">${items.location_unid}</td>
                            <td><button class="btn btn-sm btn-info dropdown-toggle" id="ddd" data-bs-toggle="dropdown" aria-haspopup="true" ria-expanded="false">Action</button>
                               <div class="dropdown-menu" aria-labelledby="ddd">
                                <a class="dropdown-item " data-bs-toggle="modal"  data-bs-target="#vacantDeclaration" id="vacant">Vacant</a> 
                                <a class="dropdown-item" data-bs-toggle="modal" data-bs-target="#underMaintainance" id="maintainance">maintainance</a>
                                <a class="dropdown-item" data-bs-toggle="modal" data-bs-target="#removeTenants" id="remove">Remove</a>
                               </div>
                            </td>
                        </tr>`;
            }).join(" ");
            //console.log(maped);
            tbody.innerHTML=maped;
            const vacant = document.querySelectorAll("#vacant");
            const maintainance = document.querySelectorAll("#maintainance");
            const removehs = document.querySelectorAll("#remove");
            vacant.forEach(function(btns){

            
            btns.addEventListener("click",function(btn){
                console.log(btn);
                const element = btn.currentTarget.parentElement.parentElement.parentElement;
              const rretunVar = getContent(element);
                console.log( rretunVar) ;
                var hseUnid =rretunVar[0];
                var hseN = rretunVar[1];
                var status = rretunVar[2];
                var tenantunid = rretunVar[3];
                console.log(hseN,status,tenantunid)
                //rretunVar[0] location unid
                //rretunVar[1] hsenumber
                vacantSubmition.addEventListener("click",()=>{
                  //send an ajax request to declare vacant house
                 // var hseUnid =rretunVar[0];
                  //var hseN = rretunVar[1];
                  console.log(hseN);
                  $.ajax({
                    url:"../php/insert_database.php",
                    method:"POST",
                    data:{
                      vacanthseNumber:true,
                      hseN,
                      hseUnid,
                      tenantunid
                    },
                    success:function(data){
                      console.log(data);
                      if(data=="house is vacant"){
                        alertcontainer.style.display='block';
                        alert.innerHTML="house is vacant";
                        alert.classList.add("show");
                        //alertcontainer.style.display = 'block';
                        setTimeout(function(){
                          alertcontainer.style.display='block';
                            alert.classList.remove("show");
                        },1000);
                        setTimeout(function(){
                          alertcontainer.style.display='none';
                            window.location.reload();
                        },1200);
                      }else{
                        alertcontainer.style.display='block';
                        alert.innerHTML="error updating status";
                        alert.classList.add("show");
                        //alertcontainer.style.display = 'block';
                        setTimeout(function(){
                          alertcontainer.style.display='block';
                            alert.classList.remove("show");
                        },1000);
                      }
                    }
                  });
                });
              });
            });
              //maintainnce 
              maintainance.forEach(function(btns){
              btns.addEventListener("click",function(btn){
                 console.log("maintaninance");
                 const element = btn.currentTarget.parentElement.parentElement.parentElement;
               const rretunVar = getContent(element);
                 console.log( rretunVar[0]) ;
                 var hseUnid =rretunVar[0];
                 var hseN = rretunVar[1];
                 var status = rretunVar[2];
                 var tenantunid = rretunVar[3];
                 //rretunVar[0] location unid
                 //rretunVar[1] hsenumber
                 houseUndermaintainance.addEventListener("click",()=>{
                   //send an ajax request to declare vacant house
                  // var hseUnid =rretunVar[0];
                   //var hseN = rretunVar[1];
                   console.log(hseN);
                   if(status=="vacant"){
                   $.ajax({
                     url:"../php/insert_database.php",
                     method:"POST",
                     data:{
                      houseUndermaintainance:true,
                       hseN,
                       hseUnid 
                     },
                     success:function(data){
                       if(data=="house is under maintainance"){
                         alertcontainer.style.display='block';
                         alert.innerHTML="house is under maintainance";
                         alert.classList.add("show");
                         //alertcontainer.style.display = 'block';
                         setTimeout(function(){
                           alertcontainer.style.display='block';
                             alert.classList.remove("show");
                         },1000);
                         setTimeout(function(){
                           alertcontainer.style.display='none';
                             window.location.reload();
                         },1200);
                       }else{
                         
                         setTimeout(function(){
                           alertcontainer.style.display='none';
                             window.location.reload();
                         },1200);
                       }
                     }
                   });
                  }else{
                         alert.innerHTML="house needs to be vacant";
                         alertcontainer.style.display = 'block';
                         alert.classList.add("show");
                         
                         setTimeout(function(){
                             alert.classList.remove("show");
                           alertcontainer.style.display='none';
                         },1000);
                  }
                 });
               });
              });
              //remove
              removehs.forEach(function(btns){ 
              btns.addEventListener("click",function(btn){
                console.log("maintaninance");
                const element = btn.currentTarget.parentElement.parentElement.parentElement;
              const rretunVar = getContent(element);
              var hseUnid =rretunVar[0];
              var hseN = rretunVar[1];
              var status = rretunVar[2];
              var tenantunid = rretunVar[3];
                //rretunVar[0] location unid
                //rretunVar[1] hsenumber
                removeHouse.addEventListener("click",()=>{
                  //send an ajax request to declare vacant house
                 // var hseUnid =rretunVar[0];
                  //var hseN = rretunVar[1];
                  if(status=="vacant"){
                  $.ajax({
                    url:"../php/insert_database.php",
                    method:"POST",
                    data:{
                      removeHouse:true,
                      hseN,
                      hseUnid 
                    },
                    success:function(data){
                      if(data=="house is removed"){
                        alertcontainer.style.display='block';
                        alert.innerHTML="house is removed";
                        alert.classList.add("show");
                        //alertcontainer.style.display = 'block';
                        setTimeout(function(){
                          alertcontainer.style.display='block';
                            alert.classList.remove("show");
                        },1000);
                        setTimeout(function(){
                          alertcontainer.style.display='none';
                            window.location.reload();
                        },1200);
                      }else{
                        alertcontainer.style.display='block';
                        alert.innerHTML="error updating status";
                        alert.classList.add("show");
                        //alertcontainer.style.display = 'block';
                        setTimeout(function(){
                          alertcontainer.style.display='block';
                            alert.classList.remove("show");
                        },1000);
                        setTimeout(function(){
                          alertcontainer.style.display='none';
                            window.location.reload();
                        },1200);
                      }
                    }
                  });
                }else{
                    alert.innerHTML="house needs to be vacant";
                    alertcontainer.style.display = 'block';
                    alert.classList.add("show");
                    
                    setTimeout(function(){
                        alert.classList.remove("show");
                      alertcontainer.style.display='none';
                    },1000);
                }
                });
              });
            });
          
        }
    });
  //get drop down items 
  $.ajax({
    url: "../php/insert_database.php",
    method: "POST",
    data: { listItems: true },
    success: function (data) {
      let jsondata = JSON.parse(data);
     // console.log(jsondata);
      let mapedArray = jsondata.map(function (items) {
        return `<li class="dropdown-item" data-value="${items.location}">
                  ${items.location}
                  <input id="locationId" value="${items.unid}" hidden/>
                </li>`;
      }).join('');
      //console.log(mapedArray);
      list.innerHTML = mapedArray;
  
      const items = list.querySelectorAll(".dropdown-item");
      items.forEach(item => {
        item.addEventListener("click", function () {
          // Access the hidden input inside the clicked item
          idvalue = item.querySelector("#locationId").value;
          datavalue = item.getAttribute("data-value");

          selected.textContent = datavalue;
          dropdown.classList.remove("open");
        });
      });
      
    }
  });
  

 


    // Toggle dropdown on click
    selected.addEventListener("click", function() {
      dropdown.classList.toggle("open");
    });
  
    // Close dropdown if clicked outside
    document.addEventListener("click", function(event) {
      if (!dropdown.contains(event.target)) {
        dropdown.classList.remove("open");
      }
    });
 
//add house event listener
addHouses.addEventListener("click",()=>{
    console.log("addHouses",datavalue);
    //check if house number is empty
    const hsenumber= document.querySelector("#housenumber").value;

    if(!hsenumber){
        //if not empty
        console.log("not empty");
        houseError.textContent="House number is required";
    }
    //ceck id data value is empty
    if(!datavalue){
        console.log("data not empty");
        locationError.textContent="select a location";
    }
    if(datavalue && hsenumber){
        //send data to database 
        locationError.textContent=" ";
        houseError.textContent=" ";
        $.ajax({
            url:"../php/insert_database.php",
            method:"POST",
            data:{
                addhouse:true,
                datavalue,
                hsenumber,
                idvalue
            },
            success:function(data){
                console.log(data);
                if(data=="house added"){
                        alertcontainer.style.display='block';
                        alert.innerHTML="House added";
                        alert.classList.add("show");
                        //alertcontainer.style.display = 'block';
                        setTimeout(function(){
                          alertcontainer.style.display='block';
                            alert.classList.remove("show");
                        },1000);
                        setTimeout(function(){
                          alertcontainer.style.display='none';
                            window.location.reload();
                        },1200);
                }
                else if(data=="house found"){
                  houseError.textContent="House number exists";
                }
                else if(data=="error occures"){
                    alert.innerHTML="error ading house";
                        alert.classList.add("show");
                        alertcontainer.style.display='block';
                        //alertcontainer.style.display = 'block';
                        setTimeout(function(){
                          alertcontainer.style.display='none';
                            alert.classList.remove("show");
                        },1000);
                }
                
            }
        });
    }
});
  //get locations fron database
  $.ajax({
    url:"../php/insert_database.php",
    method:"POST",
    data:{
      locationData:true
    },
    success:function(data){
      let jsonData = JSON.parse(data);
      //console.log(jsonData);
      let mapped = jsonData.map((items)=>{
                return `
                <li  data-value="${items.location}">${items.location}
                  <input id="locationId" value="${items.locationunid}" hidden/>
                </li>
                `;
      }).join(" ");
     // console.log(mapped);
     selectlocation.innerHTML=mapped;
      const list = document.querySelector("#selectlocation");
      const listitems= list.querySelectorAll("li");
      const selectdiv = document.querySelector(".selectdiv");
      listitems.forEach((items)=>{
        items.addEventListener("click",()=>{
          datavalue=items.getAttribute("data-value");
          idvalue = items.querySelector("#locationId").value;
          const holdervalue = document.querySelector(".holdervalue");
          holdervalue.textContent = datavalue;
          selectdiv.classList.remove("open");
           console.log(idvalue);
          if(!holdervalue.textContent){
            //console.log("empty");
          }else{
            //console.log("not empty");
            // get data for houses 
 
            $.ajax({
              url:"../php/insert_database.php",
              method:"POST",
              data:{
                housedatalocationall:true,
                idvalue
              },
              success:function(data){
                console.log(JSON.parse(data));
                //send this data to dropdown 2
                let houseData =  JSON.parse(data);
                let housmap = houseData.map((items)=>{
                   return `
                    <li  data-value="${items.house}">${items.house}
                  <input id="locationId" value="${items.no}" hidden/>
                    </li>
                   `;
                }).join(" ");
                console.log(idvalue);
                if(houseData.length < 1){
                  selecthouses.innerHTML=`<li  "no option">no option</li>`;
                  //holdervalue.textContent ='no option';
                  housedatavalue='';
                }else{
                   selecthouses.innerHTML=housmap;
                  const list = document.querySelector("#selecthouses");
                  const listitems= list.querySelectorAll("li");
                  const selectdiv = document.querySelector(".selectdiv");
                     listitems.forEach((items)=>{
                         items.addEventListener("click",(item)=>{
                          housedatavalue = items.getAttribute("data-value");
                         houseidvalue = items.querySelector("#locationId").value;
                         //holdervalue.textContent = housedatavalue;
                         console.log(item.currentTarget.parentElement.parentElement);
                         const elements = item.currentTarget.parentElement.parentElement;
                         const maincontet = elements.querySelector(".selectdiv");
                         elements.querySelector(".holdervalue").textContent=housedatavalue;
                         elements.classList.remove("open");
                       });
                   });
                }
              }
            });
          }
         });
      });
     }
   });

selectdiv.forEach((dropdown)=>{
  const holder = dropdown.querySelector(".holder");
  const holdervalue = dropdown.querySelector(".holdervalue");
  const list = dropdown.querySelector(".dropdownn");
  const items = list.querySelectorAll("li");
  console.log(list);
 /* items.forEach((items)=>{
   items.addEventListener("click",(e)=>{
      console.log(e.currentTarget);
      holdervalue.innerHTML=e.currentTarget.textContent;
      dropdown.classList.remove("open");
   });
  });*/
  holder.addEventListener("click",()=>{
   dropdown.classList.toggle("open");
  });
  document.addEventListener("click",(event)=>{
   if(!dropdown.contains(event.target)){
      dropdown.classList.remove("open");
   }
  });
});
searchbtn.addEventListener("click",()=>{
 console.log(houseDdata);
 if(housedatavalue && idvalue){
  let filterdata = houseDdata.filter((items)=>{
    return items.location_unid === idvalue &&  items.house === housedatavalue;
   });
   tbody.innerHTML=`
      <tr>
                            <td>12/10/2024</td>
                            <td>${filterdata[0].house}</td>
                            <td>${filterdata[0].location}</td>
                            <td>${filterdata[0].status}</td>
                            <td style="display: none;">${filterdata[0].location_unid}</td>
                            <td><button class="btn btn-sm btn-info dropdown-toggle" id="ddd" data-bs-toggle="dropdown" aria-haspopup="true" ria-expanded="false">Action</button>
                               <div class="dropdown-menu" aria-labelledby="ddd">
                                <a class="dropdown-item " data-bs-toggle="modal"  data-bs-target="#vacantDeclaration" id="vacant">Vacant</a> 
                                <a class="dropdown-item" data-bs-toggle="modal" data-bs-target="#underMaintainance" id="maintainance">maintainance</a>
                                <a class="dropdown-item" data-bs-toggle="modal" data-bs-target="#removeTenants" id="remove">Remove</a>
                               </div>
                            </td>
                        </tr>
    `;
    const vacant = document.querySelector("#vacant");
    const maintainance = document.querySelector("#maintainance");
    const removehs = document.querySelector("#remove");

    
      vacant.addEventListener("click",function(btn){
        console.log(btn);
        const element = btn.currentTarget.parentElement.parentElement.parentElement;
      const rretunVar = getContent(element);
        console.log( rretunVar[0]) ;
        var hseUnid =rretunVar[0];
        var hseN = rretunVar[1];
        //rretunVar[0] location unid
        //rretunVar[1] hsenumber
        vacantSubmition.addEventListener("click",()=>{
          //send an ajax request to declare vacant house
         // var hseUnid =rretunVar[0];
          //var hseN = rretunVar[1];
          console.log(hseN);
          $.ajax({
            url:"../php/insert_database.php",
            method:"POST",
            data:{
              vacanthseNumber:true,
              hseN,
              hseUnid 
            },
            success:function(data){
              if(data=="house is vacant"){
                alertcontainer.style.display='block';
                alert.innerHTML="house is vacant";
                alert.classList.add("show");
                //alertcontainer.style.display = 'block';
                setTimeout(function(){
                  alertcontainer.style.display='block';
                    alert.classList.remove("show");
                },1000);
                setTimeout(function(){
                  alertcontainer.style.display='none';
                    window.location.reload();
                },1200);
              }else{
                alertcontainer.style.display='block';
                alert.innerHTML="error updating status";
                alert.classList.add("show");
                //alertcontainer.style.display = 'block';
                setTimeout(function(){
                  alertcontainer.style.display='block';
                    alert.classList.remove("show");
                },1000);
                setTimeout(function(){
                  alertcontainer.style.display='none';
                    window.location.reload();
                },1200);
              }
            }
          });
        });
      });
    
      //maintainnce 
      maintainance.addEventListener("click",function(btn){
         console.log("maintaninance");
         const element = btn.currentTarget.parentElement.parentElement.parentElement;
       const rretunVar = getContent(element);
         console.log( rretunVar[0]) ;
         var hseUnid =rretunVar[0];
         var hseN = rretunVar[1];
         //rretunVar[0] location unid
         //rretunVar[1] hsenumber
         houseUndermaintainance.addEventListener("click",()=>{
           //send an ajax request to declare vacant house
          // var hseUnid =rretunVar[0];
           //var hseN = rretunVar[1];
           console.log(hseN);
           $.ajax({
             url:"../php/insert_database.php",
             method:"POST",
             data:{
              houseUndermaintainance:true,
               hseN,
               hseUnid 
             },
             success:function(data){
               if(data=="house is under maintainance"){
                 alertcontainer.style.display='block';
                 alert.innerHTML="house is under maintainance";
                 alert.classList.add("show");
                 //alertcontainer.style.display = 'block';
                 setTimeout(function(){
                   alertcontainer.style.display='block';
                     alert.classList.remove("show");
                 },1000);
                 setTimeout(function(){
                   alertcontainer.style.display='none';
                     window.location.reload();
                 },1200);
               }else{
                 alertcontainer.style.display='block';
                 alert.innerHTML="error updating status";
                 alert.classList.add("show");
                 //alertcontainer.style.display = 'block';
                 setTimeout(function(){
                   alertcontainer.style.display='block';
                     alert.classList.remove("show");
                 },1000);
                 setTimeout(function(){
                   alertcontainer.style.display='none';
                     window.location.reload();
                 },1200);
               }
             }
           });
         });
       });
      //remove
      removehs.addEventListener("click",function(btn){
        console.log("maintaninance");
        const element = btn.currentTarget.parentElement.parentElement.parentElement;
      const rretunVar = getContent(element);
        console.log( rretunVar[0]) ;
        var hseUnid =rretunVar[0];
        var hseN = rretunVar[1];
        //rretunVar[0] location unid
        //rretunVar[1] hsenumber
        removeHouse.addEventListener("click",()=>{
          //send an ajax request to declare vacant house
         // var hseUnid =rretunVar[0];
          //var hseN = rretunVar[1];
          console.log(hseN);
          $.ajax({
            url:"../php/insert_database.php",
            method:"POST",
            data:{
              removeHouse:true,
              hseN,
              hseUnid 
            },
            success:function(data){
              if(data=="house is removed"){
                alertcontainer.style.display='block';
                alert.innerHTML="house is removed";
                alert.classList.add("show");
                //alertcontainer.style.display = 'block';
                setTimeout(function(){
                  alertcontainer.style.display='block';
                    alert.classList.remove("show");
                },1000);
                setTimeout(function(){
                  alertcontainer.style.display='none';
                    window.location.reload();
                },1200);
              }else{
                alertcontainer.style.display='block';
                alert.innerHTML="error updating status";
                alert.classList.add("show");
                //alertcontainer.style.display = 'block';
                setTimeout(function(){
                  alertcontainer.style.display='block';
                    alert.classList.remove("show");
                },1000);
                setTimeout(function(){
                  alertcontainer.style.display='none';
                    window.location.reload();
                },1200);
              }
            }
          });
        });
      });
    


 }else{
  tbody.innerHTML = `
      <td>
             <tr colspan="5">No results found<tr>
             <td>
    `;
 }

});
});