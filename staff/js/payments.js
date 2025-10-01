function create_UUID(){
   var dt = new Date().getTime();
   var uuid = 'xyxy'.replace(/[xy]/g, function(c) {
       var r = (dt + Math.random()*16)%16 | 0;
       dt = Math.floor(dt/16);
       return (c=='x' ? r :(r&0x3|0x8)).toString(16);
   });
   return uuid;
 }
 
 function readContent(content){
    //let reader= new FileReader();
    /*reader.addEventListener("load",(e)=>{
       e.preventDefault();
       //console.log(reader.result);
    
    });*/
   var fileExtensions = ["image/jpeg", "image/png", "image/gif", "application/pdf"];
   for (var index in fileExtensions) {
     if (content[0].type === fileExtensions[index]) {
       return true; // return true only if a match is found
     }
   }
   return false; // only return false after the loop has checked all values
    /*
       if(content[0].type!="image/png"||content[0].type!="image/jpeg"||content[0].type!="image/gif")
       {
       return "file not an image";
          return content[0].type;
       }
       else
       {
          return "file ins an image";
          return content[0].type;
       }*/
    //return reader.readAsDataURL(content[0]);
    //return content[0].type;
 }

function rentcalculation(){
   $.ajax({
      url:"../php/insert_database.php",
      method:"POST",
      data:{refreshstate:true},
      success:function(data){
         console.log(data)
      }
   });
}
function alertmessagereload (alert,alertcontainer,message){
   alertcontainer.style.display='block';
                        alert.innerHTML=message;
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
function alertmessage(alert,alertcontainer,message){
   alertcontainer.style.display='block';
                        alert.innerHTML=message;
                        alert.classList.add("show");
                        //alertcontainer.style.display = 'block';
                        setTimeout(function(){
                          alertcontainer.style.display='block';
                            alert.classList.remove("show");
                        },1000);
                        setTimeout(function(){
                          alertcontainer.style.display='none';
                           
                        },1200);
}
document.addEventListener("DOMContentLoaded",()=>{
   const refreshbtn = document.querySelector("#refreshbtn");
   const tbody = document.querySelector("tbody");
   const navcash = document.querySelector("#nav-cash");
   const navtabdeposit = document.querySelector("#nav-deposit");
   const navfirstmonth = document.querySelector("#nav-firstmonth");
   const selectdiv = document.querySelectorAll(".selectdiv");
   const selectlocation = document.querySelector("#selectlocation");
   const selecthouses = document.querySelector("#selecthouses");
   const alert = document.querySelector(".alert");
   const searchbtn = document.querySelector("#searchbtn");
    const alertcontainer = document.querySelector("#alert-containerthis");
   var tenantunid = '';
   var element='';
   var idvalue='';
   var datavalue='';
   var housedatavalue='';
   var houseidvalue= '';
   var jsondata='';
   rentcalculation();
   $.ajax({
     url:"../php/insert_database.php",
     method:"POST",
     data:{fetchpaymentstatus:true},
     success:function(data){
      jsondata= JSON.parse(data);
        //console.log(jsondata);

        let maped = jsondata.map((items)=>{
         return `
            <tr>
                            <td>${items.dateadded}</td>
                            <td>${items.housenumber}</td>
                            <td>${items.location}</td>
                            <td>${items.firstname}</td>
                            <td>${items.deposit}</td>
                            <td>${items.firstmonth}</td>
                            <td>${ items.actualpayment - items.expectedpayment}</td>
                            <td><button class="btn btn-sm btn-info dropdown-toggle" id="ddd" data-bs-toggle="dropdown" aria-haspopup="true" ria-expanded="false">Action</button>
                               <div class="dropdown-menu" aria-labelledby="ddd">
                                <a class="dropdown-item" data-bs-toggle="modal" data-bs-target="#addPayment" id="dropdownaddpayment"><input value="${items.tenantunid}" hidden/>Add payment</a>
                                <a class="dropdown-item" data-bs-toggle="modal" data-bs-target="#statement" id="dropdownstatement"><input value="${items.tenantunid}" hidden/>statement</a>
                               </div>
                            </td>
                        </tr>
         `;
        }).join(" ");
       // console.log(maped);
        tbody.innerHTML=maped;
        //check if eposit is o
        //add event listener to addpayments
        if(jsondata.length>1){
         const dropdownaddpayment = document.querySelectorAll("#dropdownaddpayment");
         const dropdownstatement = document.querySelectorAll("#dropdownstatement");
         dropdownstatement.forEach((btns)=>{
            btns.addEventListener("click",(e)=>{
               element = e.currentTarget.querySelector("input").value;
               tenantunid=element;
               $.ajax({
                  url:"../php/insert_database.php",
                  method:"POST",
                  data:{
                     statement:true,
                     tenantunid
                  },
                  success:function(data){
                     let jsondata = JSON.parse(data);
                     //console.log(jsondata);
                     let mapedadata = jsondata.map((items)=>{
                        return `
                           <tr>
                               <td>${items.paymentdate}</td>
                               <td>${items.amountpaid}</td>
                               <td>${items.methodofpayment}</td>
                               <td>${items.outhorisedby}</td>
                           </tr>
                        `;
                     }).join(" ");
                     console.log(mapedadata);
                     statementtbody.innerHTML=mapedadata;
                  }
               });
            });
         });
         dropdownaddpayment.forEach((btns)=>{
          btns.addEventListener("click",(e)=>{
             element = e.currentTarget.querySelector("input").value;
             tenantunid=element;
            let filterdata =jsondata.filter((item)=>{
               return item.tenantunid===element ;
            });
             console.log(filterdata);
              //check deposit
               

               //add the rent tab
               navcash.innerHTML=`
               <div class="form-floating mt-1 mb-3">
                   <input  id="locationUnid" value="${filterdata[0].locationunid}" hidden/>
                   <input  id="housenumber" value="${filterdata[0].housenumber}" hidden/>
                   <input type="text" class="form-control" name="hse" id="text" value="${filterdata[0].housenumber}" >
                  <label for="text" class="form-label">house</label>
                  <p></p>
              </div>
              <div class="form-floating mt-1 mb-3">
                   <input type="number" class="form-control" name="text" id="rentcash"  >
                  <label for="number" class="form-label">cash</label>
                  <p></p>
              </div>
              <div class="form-group mt-1 mb-3">
                <label for="formFileSm" class="form-label">Add receipt</label>
                <input class="form-control form-control-sm" id="receipt" type="file" accept="image/png, image/jpeg, image/gif, application/pdf" value="" />
                    <p class="ms-4">jpg, jpeg ,png ,pdf</p>
               </div>
               <p id="fileError"></p>
              <div class="form-group mt-1 mb-3">
                 <button class="btn  btn-sm btn-info" id="rentPayments"> Add payment</button>
              </div>
                     `;
                     //add event listener
                     const rentPayments = document.querySelector("#rentPayments");
                     const receipt = document.querySelector("#receipt");
                    
                    
                     var receiptnewName ='';
                     var receiptState=false;
                       //handle contract files
                       receipt.addEventListener("change",()=>{
                        console.log(receipt.files);
                        if(readContent(receipt.files)==true){
                           var file = receipt.files[0];
                           var blob = file.slice(0,file.size,file.type);
                           var fileExt ='';
                           var unid=create_UUID();
                           console.log(file.type.indexOf('/'));
                           console.log(file.type.slice((file.type.indexOf('/')+1),file.type.length));
                           console.log(file.type.length);
                           if(file.type.slice((file.type.indexOf('/')+1),file.type.length)=='jpeg' || file.type.slice((file.type.indexOf('/')+1),file.type.length)=='png' || file.type.slice((file.type.indexOf('/')+1),file.type.length)=='pdf' || file.type.slice((file.type.indexOf('/')+1),file.type.length)=='jpg'){
                              //file extention ==jpg
                              fileExt= file.type.slice((file.type.indexOf('/')+1),file.type.length);
                           }else{
                              fileExt=file.type.slice((file.type.indexOf('/')+1),file.type.length);
                           }
                           //check file size
                           
                           receiptnewName=unid+'.'+ fileExt;
                           newFile = new File([blob],receiptnewName, {type: file.type});
                           
                           console.log(newFile.name);
                           //console.log(file.type.length);
                           
                           
                           //add file name to DOM 
                           //uploadTxt.innerHTML = " ";
                           //imageName.innerHTML = newName;
                        }else{
                              alert("error procesing files");
                        }
                     });
                     rentPayments.addEventListener("click",(event)=>{;
                        const rentcash = document.querySelector("#rentcash");
                        const fileError = document.querySelector("#fileError");
                        const locationUnid = document.querySelector("#locationUnid");
                        const housenumber = document.querySelector("#housenumber");
                        if(receipt.files.length>0){
                           receiptState=true;
                           fileError.textContent="";
                           fileError.classList.remove("text-danger");
                         }else{
                           receiptState=false;
                           fileError.textContent="Receipt is required";
                           fileError.classList.add("text-danger");
                         }
                       
                           
                           if(rentcash.value.trim()!='' && rentcash.value.trim() > '100'){
                              event.target.setAttribute('disabled', true);
                              const formData = new FormData();
                               formData.append("receiptFile",receipt.files[0]);
                               formData.append("receiptnewName",receiptnewName);
                               formData.append("tenantunid",tenantunid);
                               formData.append("rentCash",rentcash.value.trim());
                               formData.append("locationUnid",locationUnid.value.trim());
                               formData.append("housenumber",housenumber.value.trim());
                               formData.append("cashPaymentsStatus",true);
                              
                               console.log(housenumber);
                              //add to database 
                              $.ajax({
                                 url:"../php/insert_database.php",
                                 method:"POST",
                                 data:formData,
                                 processData: false,
                                  contentType: false,
                                 success:function(data){
                                    console.log(data);
                                    if(data=="success"){
                                       var message ="Payment add wait for approval";
                                       alertmessagereload (alert,alertcontainer,message);
                                    rentcalculation();
                                    }else{
                                       var message = data;
                                       alertmessage (alert,alertcontainer,message);
                                    }
                                    
                                 }
                              });
                           }else{
                              var message = "amount is not correct";
                              alertmessage (alert,alertcontainer,message);
                           }
                        
                     });

             
             //check deposit
             if(filterdata[0].deposit < filterdata[0].locationdeposit){
               //console.log("deposit is less");
               //add the rent tab
               navtabdeposit.innerHTML=`
               <div class="form-floating mt-1 mb-3">
                   <input type="text" class="form-control" name="hse" id="text" value="${filterdata[0].housenumber}" >
                  <label for="text" class="form-label">house</label>
                  <p></p>
              </div>
              <div class="form-floating mt-1 mb-3">
                   <input type="number" class="form-control" name="amount" id="depositmpesa"  >
                  <label for="number" class="form-label">mpesa</label>
                  <p></p>
              </div>
              <div class="form-floating mt-1 mb-3">
                   <input type="number" class="form-control" name="text" id="depositcash"  >
                  <label for="number" class="form-label">cash</label>
                  <p></p>
              </div>
              <div class="form-group mt-1 mb-3">
                 <button class="btn  btn-sm btn-info" id="depositPayments"> Add payment</button>
              </div>
                     `;
                     //add event listener
                     const depositPayments = document.querySelector("#depositPayments");
                     depositPayments.addEventListener("click",(event)=>{
                        const depositmpesa = document.querySelector("#depositmpesa");
                        const depositcash = document.querySelector("#depositcash");
                        //check if only one field if field
                        if(depositmpesa.value.trim() && depositcash.value.trim()){
                           //error message
                           var message ="Only on field is required";
                           alertmessage (alert,alertcontainer,message);
                        }else{
                           if(depositmpesa.value.trim()!='' && depositmpesa.value.trim()==filterdata[0].locationdeposit && depositcash.value.trim() > '100'){
                              var message ="amount is okay";
                              alertmessage (alert,alertcontainer,message);
                           }else{
                              var message ="amount is not correct";
                           alertmessage (alert,alertcontainer,message);
                           }
                           if(depositcash.value.trim()!='' && depositcash.value.trim()==filterdata[0].locationdeposit && depositcash.value.trim() > '100'){
                              event.target.setAttribute('disabled', true);
                              //add to database 
                              $.ajax({
                                 url:"../php/insert_database.php",
                                 method:"POST",
                                 data:{
                                       cashdepositstatus:true,
                                       depositamount:depositcash.value.trim(),
                                       tenantunid
                                 },
                                 success:function(data){
                                    if(data=="success"){
                                       var message ="Deposit is added";
                                    alertmessagereload (alert,alertcontainer,message);
                                    }else{
                                       var message =data;
                                    alertmessage (alert,alertcontainer,message);
                                    }
                                    
                                 }
                              });
                           }else{
                              var message = "amount is not correct";
                           alertmessage (alert,alertcontainer,message);
                           }
                        }
                     });

             }else{
               //console.log("error");
               navtabdeposit.innerHTML=`deposit already done`;
             }

             //check if first month is 0
             if(filterdata[0].firstmonth == '0'){
                 //add the rent tab
                 navfirstmonth.innerHTML=`
                 <div class="form-floating mt-1 mb-3">
                     <input type="text" class="form-control" name="hse" id="text" value="${filterdata[0].housenumber}" >
                    <label for="text" class="form-label">house</label>
                    <p></p>
                </div>
                <div class="form-floating mt-1 mb-3">
                     <input type="number" class="form-control" name="amount" id="firstmonthmpesa"  >
                    <label for="number" class="form-label">mpesa</label>
                    <p></p>
                </div>
                <div class="form-floating mt-1 mb-3">
                     <input type="number" class="form-control" name="text" id="firstmonthcash"  >
                    <label for="number" class="form-label">cash</label>
                    <p></p>
                </div>
                <div class="form-group mt-1 mb-3">
                   <button class="btn  btn-sm btn-info" id="firstmonthPayments"> Add payment</button>
                </div>
                       `;
                       //add event listener
                       const firstmonthPayments = document.querySelector("#firstmonthPayments");
                       firstmonthPayments.addEventListener("click",(event)=>{
                          const firstmonthmpesa = document.querySelector("#firstmonthmpesa");
                          const firstmonthcash = document.querySelector("#firstmonthcash");
                          //check if only one field if field
                          if(firstmonthmpesa.value.trim() && firstmonthcash.value.trim()){
                             //error message
                             var message ="Only on field is required";
                             alertmessage (alert,alertcontainer,message);
                          }else{
                             if(firstmonthmpesa.value.trim()!='' && firstmonthmpesa.value.trim() > '100'){
                                var message ="amount is okay";
                                alertmessage (alert,alertcontainer,message);
                             }else{
                                var message ="amount is not correct";
                             alertmessage (alert,alertcontainer,message);
                             }
                             if(firstmonthcash.value.trim()!='' && firstmonthcash.value.trim() > '100'){
                              event.target.setAttribute('disabled', true);
                                //add to database 
                                $.ajax({
                                   url:"../php/insert_database.php",
                                   method:"POST",
                                   data:{
                                         cashfirstmonthcashtatus:true,
                                         firstmonthcashamount:firstmonthcash.value.trim(),
                                         tenantunid
                                   },
                                   success:function(data){
                                      if(data=="success"){
                                         var message ="firstmonthcash is added";
                                      alertmessagereload (alert,alertcontainer,message);
                                      }else{
                                         var message = data;
                                      alertmessage (alert,alertcontainer,message);
                                      }
                                      
                                   }
                                });
                             }else{
                                var message ="amount should be more than 100";
                             alertmessage (alert,alertcontainer,message);
                             }
                          }
                       });
             }else{
               navfirstmonth.innerHTML = `payment already done`;
             }
            });
         });
        }else{

        }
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
           })
         }
         console.log();
       });
     });
     
   }
 });

   refreshbtn.addEventListener("click",()=>{
      rentcalculation();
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

   //search btn
   searchbtn.addEventListener("click", () => {
      console.log(jsondata); // Log the original data for debugging
  
      if(housedatavalue && idvalue){
         let filterdta = jsondata.filter((items) => {
            return items.locationunid === idvalue && items.housenumber === housedatavalue; // Filter items matching datavalue
        });
        tbody.innerHTML = `
             <tr>
                            <td>${filterdta[0].dateadded}</td>
                            <td>${filterdta[0].housenumber}</td>
                            <td>${filterdta[0].location}</td>
                            <td>${filterdta[0].firstname}</td>
                            <td>${filterdta[0].deposit}</td>
                            <td>${filterdta[0].firstmonth}</td>
                            <td>${ filterdta[0].actualpayment - filterdta[0].expectedpayment}</td>
                            <td><button class="btn btn-sm btn-info dropdown-toggle" id="ddd" data-bs-toggle="dropdown" aria-haspopup="true" ria-expanded="false">Action</button>
                               <div class="dropdown-menu" aria-labelledby="ddd">
                                <a class="dropdown-item" data-bs-toggle="modal" data-bs-target="#addPayment" id="dropdownaddpayment"><input value="${filterdta[0].tenantunid}" hidden/>Add payment</a>
                                <a class="dropdown-item" data-bs-toggle="modal" data-bs-target="#statement" id="dropdownstatement"><input value="${filterdta[0].tenantunid}" hidden/>statement</a>
                               </div>
                            </td>
                        </tr>
        `;
      
      if(filterdta.length>0){
         const dropdownaddpayment = document.querySelector("#dropdownaddpayment");
         const dropdownstatement = document.querySelector("#dropdownstatement");
         dropdownstatement.addEventListener("click",(e)=>{
            console.log("cliked");
               element = e.currentTarget.querySelector("input").value;
               tenantunid=element;
               $.ajax({
                  url:"../php/insert_database.php",
                  method:"POST",
                  data:{
                     statement:true,
                     tenantunid
                  },
                  success:function(data){
                     let jsondata = JSON.parse(data);
                     //console.log(jsondata);
                     let mapedadata = jsondata.map((items)=>{
                        return `
                           <tr>
                               <td>${items.paymentdate}</td>
                               <td>${items.amountpaid}</td>
                               <td>${items.methodofpayment}</td>
                               <td>${items.outhorisedby}</td>
                           </tr>
                        `;
                     }).join(" ");
                     console.log(mapedadata);
                     statementtbody.innerHTML=mapedadata;
                  }
               });
            });
         
            dropdownaddpayment.addEventListener("click",(e)=>{
             element = e.currentTarget.querySelector("input").value;
             tenantunid=element;
            let filterdata =jsondata.filter((item)=>{
               return item.tenantunid===element ;
            });
             //console.log(filterdata[0].deposit);
              //check deposit
               

               //add the rent tab
               navcash.innerHTML=`
               <div class="form-floating mt-1 mb-3">
                   <input type="text" class="form-control" name="hse" id="text" value="${filterdata[2].housenumber}" >
                  <label for="text" class="form-label">house</label>
                  <p></p>
              </div>
              <div class="form-floating mt-1 mb-3">
                   <input type="number" class="form-control" name="text" id="rentcash"  >
                  <label for="number" class="form-label">cash</label>
                  <p></p>
              </div>
              <div class="form-group mt-1 mb-3">
                <label for="formFileSm" class="form-label">national id</label>
                <input class="form-control form-control-sm" id="nationalId" type="file" accept="image/png, image/jpeg, image/gif, application/pdf" value="" />
                    <p class="ms-4">jpg, jpeg ,png ,pdf</p>
               </div>
            
              <div class="form-group mt-1 mb-3">
                 <button class="btn  btn-sm btn-info" id="rentPayments"> Add ayment</button>
              </div>
                     `;
                     //add event listener
                     const rentPayments = document.querySelector("#rentPayments");
                     rentPayments.addEventListener("click",(event)=>{;
                        const rentcash = document.querySelector("#rentcash");
                        
                           if(rentcash.value.trim()!='' && rentcash.value.trim() > '100'){
                              event.target.setAttribute('disabled', true);
                              //add to database 
                              $.ajax({
                                 url:"../php/insert_database.php",
                                 method:"POST",
                                 data:{
                                       rentcashcolectionstatus:true,
                                       rentcashamount:rentcash.value.trim(),
                                       tenantunid
                                 },
                                 success:function(data){
                                    if(data=="success"){
                                       var message ="rent collection is added";
                                    alertmessagereload (alert,alertcontainer,message);
                                    rentcalculation();
                                    }else{
                                       var message = data;
                                    alertmessage (alert,alertcontainer,message);
                                    }
                                    
                                 }
                              });
                           }else{
                              var message = "amount is not correct";
                           alertmessage (alert,alertcontainer,message);
                           }
                        
                     });

             
             //check deposit
             if(filterdata[0].deposit < filterdata[0].locationdeposit){
               //console.log("deposit is less");
               //add the rent tab
               navtabdeposit.innerHTML=`
               <div class="form-floating mt-1 mb-3">
                   <input type="text" class="form-control" name="hse" id="text" value="${filterdata[0].housenumber}" >
                  <label for="text" class="form-label">house</label>
                  <p></p>
              </div>
              <div class="form-floating mt-1 mb-3">
                   <input type="number" class="form-control" name="amount" id="depositmpesa"  >
                  <label for="number" class="form-label">mpesa</label>
                  <p></p>
              </div>
              <div class="form-floating mt-1 mb-3">
                   <input type="number" class="form-control" name="text" id="depositcash"  >
                  <label for="number" class="form-label">cash</label>
                  <p></p>
              </div>
              <div class="form-group mt-1 mb-3">
                 <button class="btn  btn-sm btn-info" id="depositPayments"> Add payment</button>
              </div>
                     `;
                     //add event listener
                     const depositPayments = document.querySelector("#depositPayments");
                     depositPayments.addEventListener("click",(event)=>{
                        const depositmpesa = document.querySelector("#depositmpesa");
                        const depositcash = document.querySelector("#depositcash");
                        //check if only one field if field
                        if(depositmpesa.value.trim() && depositcash.value.trim()){
                           //error message
                           var message ="Only on field is required";
                           alertmessage (alert,alertcontainer,message);
                        }else{
                           if(depositmpesa.value.trim()!='' && depositmpesa.value.trim()==filterdata[0].locationdeposit && depositcash.value.trim() > '100'){
                              var message ="amount is okay";
                              alertmessage (alert,alertcontainer,message);
                           }else{
                              var message ="amount is not correct";
                           alertmessage (alert,alertcontainer,message);
                           }
                           if(depositcash.value.trim()!='' && depositcash.value.trim()==filterdata[0].locationdeposit && depositcash.value.trim() > '100'){
                              event.target.setAttribute('disabled', true);
                              //add to database 
                              $.ajax({
                                 url:"../php/insert_database.php",
                                 method:"POST",
                                 data:{
                                       cashdepositstatus:true,
                                       depositamount:depositcash.value.trim(),
                                       tenantunid
                                 },
                                 success:function(data){
                                    if(data=="success"){
                                       var message ="Deposit is added";
                                    alertmessagereload (alert,alertcontainer,message);
                                    }else{
                                       var message =data;
                                    alertmessage (alert,alertcontainer,message);
                                    }
                                    
                                 }
                              });
                           }else{
                              var message = "amount is not correct";
                           alertmessage (alert,alertcontainer,message);
                           }
                        }
                     });

             }else{
               //console.log("error");
               navtabdeposit.innerHTML=`deposit already done`;
             }

             //check if first month is 0
             if(filterdata[0].firstmonth == '0'){
                 //add the rent tab
                 navfirstmonth.innerHTML=`
                 <div class="form-floating mt-1 mb-3">
                     <input type="text" class="form-control" name="hse" id="text" value="${filterdata[0].housenumber}" >
                    <label for="text" class="form-label">house</label>
                    <p></p>
                </div>
                <div class="form-floating mt-1 mb-3">
                     <input type="number" class="form-control" name="amount" id="firstmonthmpesa"  >
                    <label for="number" class="form-label">mpesa</label>
                    <p></p>
                </div>
                <div class="form-floating mt-1 mb-3">
                     <input type="number" class="form-control" name="text" id="firstmonthcash"  >
                    <label for="number" class="form-label">cash</label>
                    <p></p>
                </div>
                <div class="form-group mt-1 mb-3">
                   <button class="btn  btn-sm btn-info" id="firstmonthPayments"> Add payment</button>
                </div>
                       `;
                       //add event listener
                       const firstmonthPayments = document.querySelector("#firstmonthPayments");
                       firstmonthPayments.addEventListener("click",(event)=>{
                          const firstmonthmpesa = document.querySelector("#firstmonthmpesa");
                          const firstmonthcash = document.querySelector("#firstmonthcash");
                          //check if only one field if field
                          if(firstmonthmpesa.value.trim() && firstmonthcash.value.trim()){
                             //error message
                             var message ="Only on field is required";
                             alertmessage (alert,alertcontainer,message);
                          }else{
                             if(firstmonthmpesa.value.trim()!='' && firstmonthmpesa.value.trim() > '100'){
                                var message ="amount is okay";
                                alertmessage (alert,alertcontainer,message);
                             }else{
                                var message ="amount is not correct";
                             alertmessage (alert,alertcontainer,message);
                             }
                             if(firstmonthcash.value.trim()!='' && firstmonthcash.value.trim() > '100'){
                              event.target.setAttribute('disabled', true);
                                //add to database 
                                $.ajax({
                                   url:"../php/insert_database.php",
                                   method:"POST",
                                   data:{
                                         cashfirstmonthcashtatus:true,
                                         firstmonthcashamount:firstmonthcash.value.trim(),
                                         tenantunid
                                   },
                                   success:function(data){
                                      if(data=="success"){
                                         var message ="firstmonthcash is added";
                                      alertmessagereload (alert,alertcontainer,message);
                                      }else{
                                         var message = data;
                                      alertmessage (alert,alertcontainer,message);
                                      }
                                      
                                   }
                                });
                             }else{
                                var message ="amount should be more than 100";
                             alertmessage (alert,alertcontainer,message);
                             }
                          }
                       });
             }else{
               navfirstmonth.innerHTML = `payment already done`;
             }
            });
         
        }else{
         tbody.innerHTML = `
             <td>
             <tr colspan="10">No results found<tr>
             <td>
         `;
        }
      console.log(filterdta); // Log the filtered data
      }
  });

});