
document.addEventListener("DOMContentLoaded",function(){
    const request1= this.getElementById("button1");
    request1.addEventListener("click",function(event){
        event.preventDefault();
       

        
        const content1=document.getElementById("name").value.trim();



                if(content1===""){
                    alert("content is required");
                }
                else{
                    window.location.href="../../../app/views/manager/manager_post_create2.php";
                }
    });
});