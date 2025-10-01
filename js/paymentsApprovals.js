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

function checkFileType(url) {
    const pdfExtensions = ['.pdf'];
    const imageExtensions = ['.jpg', '.jpeg', '.png', '.gif', '.bmp'];

    // Get the file extension from the URL
    const fileExtension = url.substring(url.lastIndexOf('.')).toLowerCase();

    if (pdfExtensions.includes(fileExtension)) {
        return 'pdf';
    } else if (imageExtensions.includes(fileExtension)) {
        return 'image';
    } else {
        return 'unknown'; // Unknown file type
    }
}

addEventListener("DOMContentLoaded",()=>{
    const tbody = document.querySelector("tbody");
    const alert = document.querySelector(".alert");
    const alertcontainer = document.querySelector("#alert-containerthis");
    $.ajax({
        url:"insert_database.php",
        method:"POST",
        data:{
            fetchPaymentData:true
        },
        success:(data)=>{
            const jsonData = JSON.parse(data);
            const maped = jsonData.map(items=>{
                return `
                  <tr>
                            <td>${items.eventdate}</td>
                            <td>${items.paymentTracking}</td>
                            <td>${items.locationUnid}</td>
                            <td>${items.hse}</td>
                            <td>${items.amountpaid}</td>
                            <td>
                            <button class="btn btn-sm btn-info" data-set="${items.receiptPath}" data-bs-toggle="modal" data-bs-target="#addHouse" id="renderReceipt">View</button>
                            </td>
                            <td>${items.uploadedBy}</td>
                            <td>${items.paymentStatus}</td>
                            <td><button class="btn btn-sm btn-info dropdown-toggle" id="ddd" data-bs-toggle="dropdown" aria-haspopup="true" ria-expanded="false">Action</button>
                               <div class="dropdown-menu" aria-labelledby="ddd">
                                <a class="dropdown-item" data-bs-toggle="modal" data-set="${items.paymentTracking}" data-bs-target="#Approve" id="ApprovedPointer">Approved</a>
                                <a class="dropdown-item" data-bs-toggle="modal" data-set="${items.paymentTracking}" data-bs-target="#decline" id="declinedPointer">Declined</a>
                               </div>
                            </td>
                        </tr>
                `;
            }).join("");
            console.log(maped);
            //fileContent
            tbody.innerHTML = maped;
            const ApprovedPointer = document.querySelectorAll("#ApprovedPointer");
            const declinedPointer = document.querySelectorAll("#declinedPointer");
            const approvedtrackingId = document.querySelector("#approvedtrackingId");
            const declinedtrackingId = document.querySelector("#declinedtrackingId");
            
            ApprovedPointer.forEach(btn=>{
                btn.addEventListener("click",(e)=>{
                    approvedtrackingId.value=e.target.dataset.set
                });
            });
            declinedPointer.forEach(btn=>{
                btn.addEventListener("click",(e)=>{
                    declinedtrackingId.value=e.target.dataset.set
                });
            });

            const renderReceipt = document.querySelectorAll("#renderReceipt");
            
            renderReceipt.forEach(btn=>{
                btn.addEventListener("click",(event)=>{
                    const fileContent = document.querySelector("#fileContent");
                    fileContent.innerHTML='';
                    //check file type
                    let filePath =  event.target.dataset.set;
                   let fileType =  checkFileType(filePath);
                   if(fileType == "pdf"){
                    const embed = document.createElement("embed");
                    embed.setAttribute("src", filePath);
                    embed.setAttribute("type", "application/pdf");
                    embed.setAttribute("width", "600");
                    embed.setAttribute("height", "400");
                    fileContent.appendChild(embed);
                   }else{
                    const img = document.createElement("img");
                    img.setAttribute("src", filePath);
                    img.setAttribute("width", "600");
                    img.setAttribute("height", "400");
                    fileContent.appendChild(img);
                   }
                    console.log(event.target.dataset.set);
                });
            });
            //ad event listeners
            const ApprovePayment = document.querySelector("#ApprovePayment");
            const declinePayment = document.querySelector("#declinePayment");

            declinePayment.addEventListener("click",(event)=>{
                const declineReceipt = declinedtrackingId.value;
                $.ajax({
                    url:"insert_database.php",
                    method:"POST",
                    data:{declineReceipt},
                    success:(data)=>{
                        if(data == "Declined"){
                            var message = data;
                            alertmessagereload(alert,alertcontainer,message);
                        }else{
                            var message = data;
                            alertmessage(alert,alertcontainer,message);
                        }
                    }
                });
            });
            ApprovePayment.addEventListener("click",(event)=>{
                const approveReceipt = approvedtrackingId.value;
                $.ajax({
                    url:"insert_database.php",
                    method:"POST",
                    data:{approveReceipt},
                    success:(data)=>{
                        if(data == "Approved"){
                            var message = data;
                            alertmessagereload(alert,alertcontainer,message);
                        }else{
                            var message = data;
                            alertmessage(alert,alertcontainer,message);
                        }
                    }
                });

            });
        }
    });
});