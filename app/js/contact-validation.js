$(document).ready(function(){
   $(".contact-validation").validate({
   rules: {
            name:{
                required: true 
            },
            email:{
                required: true ,
              email :true
            }
        }, messages:{
            name:{required: "هذا الحق مطلوب"} ,
            email:{required: "هذا الحقل مطلوب" ,email :"هذا الحق يجب ان يكون بريد الكتروني "} 
        }
    });
});