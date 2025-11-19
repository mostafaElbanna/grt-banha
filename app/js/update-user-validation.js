$(document).ready(function(){
   $(".update-user-validation").validate({
        rules: {
            username:{
                required: true 
            },
            password:{
                required: true ,
                maxlength: 60 ,
                minlength: 3
            }
        }, messages:{
            username:{required: "هذا الحق مطلوب"} ,
            password:{required: "هذا الحقل مطلوب" , maxlength: "لا يجب أن يزيد هذا الحق عن 60 حرفاً" , minlength: "لا يجب أن يقل محتوى هذا الحقل عن ثلاثة أحرف"} 
        }
    });
});