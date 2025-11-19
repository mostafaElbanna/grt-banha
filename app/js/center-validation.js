$(document).ready(function(){
   $(".center-add-validation").validate({
        rules: {
            centerMap:{
                required: true 
            },
            centerName:{
                required: true 
            },
            centerAdd:{
                required: true 
            },
            centerPhone1:{
                required: true 
            },
            centerPhone2:{
                required: true 
            },
            centerDesc:{
                required: true 
            },
            centerDates:{
                required: true 
            },
            centerLoc:{
                required: true 
            },
            centerType:{
                required: true 
            }
        }, messages:{
            centerMap:{required: "هذا الحق مطلوب"}, 
            centerName:{required: "هذا الحق مطلوب"},
            centerAdd:{required: "هذا الحق مطلوب"},
            centerPhone1:{required: "هذا الحق مطلوب"},
            centerPhone2:{required: "هذا الحق مطلوب"} ,
            centerDesc:{required: "هذا الحق مطلوب"} ,
            centerLoc:{required: "هذا الحق مطلوب"} ,
            centerType:{required: "هذا الحق مطلوب"} ,
            centerDates:{required: "هذا الحق مطلوب"} 
        }
    });
    $(".center-update-validation").validate({
        rules: {
            uCenterName:{
                required: true 
            }
        }, messages:{
            uCenterName:{required: "هذا الحق مطلوب"}
        }
    });
    $(".center-delete-validation").validate({
        rules: {
            deletedCenter:{
                required: true 
            }
        }, messages:{
            deletedCenter:{required: "هذا الحق مطلوب"}
        }
    });
});

