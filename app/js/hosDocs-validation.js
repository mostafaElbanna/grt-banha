$(document).ready(function(){
   $(".hosDoc").validate({
        rules: {
            doctorName:{
                required: true 
            },
            doctorDates:{
                required: true 
            },
            doctorHos:{
                required: true 
            },
            doctorSpecific:{
                required: true 
            }
        }, messages:{
            doctorName:{required: "هذا الحق مطلوب"}, 
            doctorDates:{required: "هذا الحق مطلوب"},
            doctorHos:{required: "هذا الحق مطلوب"},
            doctorSpecific:{required: "هذا الحق مطلوب"} 
        }
    });
});