$(document).ready(function(){
   $(".doctor-add-validation").validate({
        rules: {
            doctorName:{
                required: true 
            },
            doctorSpecefic:{
                required: true 
            },
            doctorWait:{
                required: true 
            },
            doctorClinic:{
                required: true 
            },
            doctorHos:{
                required: true 
            },
            doctorHosAdd:{
                required: true 
            },
            doctorMap:{
                required: true 
            },
            doctorDates:{
                required: true 
            },
            doctorDesc:{
                required: true 
            },
            doctorLoc:{
                required: true 
            }
        }, messages:{
            doctorName:{required: "هذا الحق مطلوب"}, 
            doctorSpecefic:{required: "هذا الحق مطلوب"},
            doctorWait:{required: "هذا الحق مطلوب"},
            doctorClinic:{required: "هذا الحق مطلوب"},
            doctorHos:{required: "هذا الحق مطلوب"},
            doctorHosAdd:{required: "هذا الحق مطلوب"},
            doctorMap:{required: "هذا الحق مطلوب"},
            doctorDates:{required: "هذا الحق مطلوب"},
            doctorLoc:{required: "هذا الحق مطلوب"},
            doctorDesc:{required: "هذا الحق مطلوب"}
        }
    });
    $(".doctor-update-validation").validate({
        rules: {
            uDoctorName:{
                required: true 
            }
        }, messages:{
            uDoctorName:{required: "هذا الحق مطلوب"}
        }
    });
    $(".doctor-delete-validation").validate({
        rules: {
            deletedDoctor:{
                required: true 
            }
        }, messages:{
            deletedDoctor:{required: "هذا الحق مطلوب"}
        }
    });
});