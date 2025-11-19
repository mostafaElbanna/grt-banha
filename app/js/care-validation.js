$(document).ready(function(){
   $(".care-add-validation").validate({
        rules: {
            careMap:{
                required: true 
            },
            careName:{
                required: true 
            },
            careAdd:{
                required: true 
            },
            carePhone1:{
                required: true 
            },
            carePhone2:{
                required: true 
            },
            careDesc:{
                required: true 
            },
            careDates:{
                required: true 
            },
            careLoc:{
                required: true 
            }
        }, messages:{
            careMap:{required: "هذا الحق مطلوب"}, 
            careName:{required: "هذا الحق مطلوب"},
            careAdd:{required: "هذا الحق مطلوب"},
            carePhone1:{required: "هذا الحق مطلوب"},
            carePhone2:{required: "هذا الحق مطلوب"} ,
            careDesc:{required: "هذا الحق مطلوب"} ,
            careLoc:{required: "هذا الحق مطلوب"} ,
            careDates:{required: "هذا الحق مطلوب"} 
        }
    });
    $(".care-update-validation").validate({
        rules: {
            uCareName:{
                required: true 
            }
        }, messages:{
            uCareName:{required: "هذا الحق مطلوب"}
        }
    });
    $(".care-delete-validation").validate({
        rules: {
            deletedCare:{
                required: true 
            }
        }, messages:{
            deletedCare:{required: "هذا الحق مطلوب"}
        }
    });
});