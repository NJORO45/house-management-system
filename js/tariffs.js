
document.addEventListener("DOMContentLoaded",()=>{
    const tbody = document.querySelector("tbody");
    const locationeedittariffsbutton = document.querySelector("#locationeedittariffsbutton");
    
  const alert = document.querySelector(".alert");
  const alertcontainer = document.querySelector("#alert-containerthis");
  const dropdown = document.querySelector(".dropdown-container");
  const addHouses = document.querySelector("#addHouses");
  const selected = dropdown.querySelector(".dropdown-selected");
  const list = dropdown.querySelector(".dropdown-list");
  const addtariffsbutton = document.querySelector("#addtariffsbutton");
  const addDeposite = document.querySelector("#addtariffs #deposite");
  const addRent = document.querySelector("#addtariffs #rent");
  const depositeError = document.querySelector("#addtariffs  #depositeError");
  const rentError = document.querySelector("#addtariffs  #rentError");
  let addDepositeStatus =false;
  let addRentStatus =false;
  let idvalue='';
  let datavalue;
    var element='';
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
            // Access the hidden input inside the clicked items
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
  //get tenants from  database
$.ajax({
    url:"../php/insert_database.php",
    method:"POST",
    data:{tariffdata:true},
    success:function(data){
      //console.log(JSON.parse(data));
      let tenantsjson = JSON.parse(data);
      if(tenantsjson.length<1){
        tbody.innerHTML=`
         <tr>
            <td colspan="8" class="text-center">no records found</td>
         </tr>
        `;
      }else{
        let tenantsmap = tenantsjson.map((tenantitem)=>{
          return `
                <tr>
                                
                                <td class="align-middle">${tenantitem.location}</td>
                                <td class="align-middle">${tenantitem.locationdeposit}</td>
                                <td class="align-middle">${tenantitem.rent}</td>
                                <td><button class="btn btn-sm btn-info dropdown-toggle" id="ddd" data-bs-toggle="dropdown" aria-haspopup="true" ria-expanded="false">Action</button>
                                   <div class="dropdown-menu" aria-labelledby="ddd">
                                    <a class="dropdown-item" data-bs-toggle="modal" data-bs-target="#locationeedittariffs" id="locationunidtariffs">update<input  value="${tenantitem.locationnid}" hidden/></a>
                                   </div>
                                </td>
                            </tr>
          `;
        }).join(" ");

        //console.log(tenantsjson.length);
        tbody.innerHTML=tenantsmap;

        const locationunidtariffs = document.querySelectorAll("#locationunidtariffs");
        locationunidtariffs.forEach((btn)=>{
          btn.addEventListener("click",(e)=>{
             element=e.currentTarget.querySelector("input").value;
            let slicedata = tenantsjson.filter(function(item){
                  return item.locationnid===element;
            });
            const tenantInfobody = document.querySelector("#locationeedittariffs .modal-dialog .modal-body .row");
           //console.log(slicedata);
            //base url
           ;
            
            //path url
            //fullpath
            //render this data to info modal
            tenantInfobody.innerHTML= ` 
            <div class="col-12">
                <div class="form-floating mt-1 mb-3">
                    <input type="email" class="form-control" name="" id="" placeholder="name@example.com" value="${slicedata[0].location}" readonly>
                    <label for="email" class="form-label">Location</label>
                    <p class="lAlert"></p>
                </div>
            </div>
            <div class="col-12">
                <div class="form-floating mt-1 mb-3">
                    <input type="email" class="form-control" name="email" id="" placeholder="name@example.com" value="${slicedata[0].locationdeposit}" readonly>
                    <label for="email" class="form-label">current deposit tariff</label>
                    <p class="lAlert"></p>
                </div>
            </div>
            <div class="col-12">
                <div class="form-floating mt-1 mb-3">
                    <input type="email" class="form-control" name="email" id="newdeposittariff" placeholder="name@example.com" value="" required>
                    <label for="email" class="form-label">new deposit tariff</label>
                    <p class="phoneAlert"></p>
                </div>
            </div>
             <div class="col-12">
                <div class="form-floating mt-1 mb-3">
                    <input type="email" class="form-control" name="email" id="" placeholder="name@example.com" value="${slicedata[0].rent}" readonly>
                    <label for="email" class="form-label">curent rent tariff</label>
                    <p class="lAlert"></p>
                </div>
            </div>
            <div class="col-12">
                <div class="form-floating mt-1 mb-3">
                    <input type="email" class="form-control" name="email" id="newrenttariff" placeholder="name@example.com" value="" required>
                    <label for="email" class="form-label">New rent tariff</label>
                    <p class="phoneAlert"></p>
                </div>
            </div>
               `;
               document.querySelector("#newdeposittariff").addEventListener('input', function(event) {
                // Replace non-numeric characters with an empty string
                event.target.value = event.target.value.replace(/[^0-9]/g, '');
            });
            document.querySelector("#newrenttariff").addEventListener('input', function(event) {
                // Replace non-numeric characters with an empty string
                event.target.value = event.target.value.replace(/[^0-9]/g, '');
            });
            //add event listener
            locationeedittariffsbutton.addEventListener("click",(event)=>{
                const newdeposittariff = document.querySelector("#newdeposittariff").value;
                const newrenttariff = document.querySelector("#newrenttariff").value;
               // console.log(event.target.id);
                if(event.target.id=="locationeedittariffsbutton"){
                    //event.target.setAttribute("disabled",true);
                    if(newrenttariff!='' && newdeposittariff!=''){
                        //send data to database
                        $.ajax({
                            url:"../php/insert_database.php",
                            method:"POST",
                            data:{
                                newtariffs:true,
                                newrenttariff,
                                newdeposittariff,
                                element
                            },
                            success:function(data){
                              console.log(data);
                               if(data=="success"){
                                alertcontainer.style.display='block';
                        alert.innerHTML="tariff updated succesfully";
                        alert.classList.add("show");
                        //alertcontainer.style.display = 'block';
                        setTimeout(function(){
                            alert.classList.remove("show");
                          alertcontainer.style.display='none';
                        },2000);
                        setTimeout(function(){
                          alertcontainer.style.display='none';
                            window.location.reload();
                        },2200);

                               }else{
                        alert.innerHTML=data;
                        alertcontainer.style.display='block';
                        alert.classList.add("show");
                        //alertcontainer.style.display = 'block';
                        setTimeout(function(){
                            alert.classList.remove("show");
                            alertcontainer.style.display='none';
                        },2000);
                      

                               }
                            }
                        });
                    }else{
                        alert.innerHTML="check your inputs";
                        alertcontainer.style.display='block';
                        alert.classList.add("show");
                        //alertcontainer.style.display = 'block';
                        setTimeout(function(){
                          alertcontainer.style.display='none';
                            alert.classList.remove("show");
                        },2000);
                    }
                }
            });
          })
      });

    }
}
});
addDeposite.addEventListener("blur",()=>{
  if(addDeposite.value!=''){
    depositeError.innerHTML=' ';
    addDepositeStatus=true;
  }else{
    depositeError.innerHTML='empty deposite value';
    addDepositeStatus=false;
  }
});
addRent.addEventListener("blur",()=>{
  if(addRent.value!=''){
    rentError.innerHTML = ' ';
    addRentStatus=true;
  }else{
    rentError.innerHTML = 'empt rent value';
    addRentStatus=false;

  }
});

addtariffsbutton.addEventListener("click",()=>{
  if(selected.textContent!='Select an option' && addDepositeStatus && addRentStatus){
    //submit data
    const locationvalue = selected.textContent.trim();
    const depositeValue = addDeposite.value.trim();
    const rentValue = addRent.value.trim();
    console.log(idvalue)
    $.ajax({
      url:"../php/insert_database.php",
      method:"POST",
      data:{
        addTarriffStatus:true,
        locationvalue,
        idvalue,
        depositeValue,
        rentValue
      },
      success:(data)=>{
        console.log(data);
        const jsonData = JSON.parse(data);
        if(jsonData.message=='Tariff added'){
          alertcontainer.style.display='block';
          alert.innerHTML="Tariff added";
          alert.classList.add("show");
          //alertcontainer.style.display = 'block';
          setTimeout(function(){
            alertcontainer.style.display='block';
              alert.classList.remove("show");
          },2000);
          setTimeout(function(){
            alertcontainer.style.display='none';
              window.location.reload();
          },2200);
        }else{
          alertcontainer.style.display='block';
          alert.innerHTML=jsonData.message;
          alert.classList.add("show");
          //alertcontainer.style.display = 'block';
          setTimeout(function(){
            alertcontainer.style.display='block';
              alert.classList.remove("show");
          },2000);
        }
      },
      error:(xhr,status,error)=>{
        console.log(error);
      }
    });
  }

});
});