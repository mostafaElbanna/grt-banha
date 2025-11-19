$(document).ready(function(){
   $(".blood-add-validation").validate({
        rules: {
            bloodMap:{
                required: true 
            },
            bloodName:{
                required: true 
            },
            bloodAdd:{
                required: true 
            },
            bloodPhone1:{
                required: true 
            },
            bloodPhone2:{
                required: true 
            },
            bloodDesc:{
                required: true 
            },
            bloodDates:{
                required: true 
            },
            bloodLoc:{
                required: true 
            }
        }, messages:{
            bloodMap:{required: "هذا الحق مطلوب"}, 
            bloodName:{required: "هذا الحق مطلوب"},
            bloodAdd:{required: "هذا الحق مطلوب"},
            bloodPhone1:{required: "هذا الحق مطلوب"},
            bloodPhone2:{required: "هذا الحق مطلوب"} ,
            bloodDesc:{required: "هذا الحق مطلوب"} ,
            bloodLoc:{required: "هذا الحق مطلوب"} ,
            bloodDates:{required: "هذا الحق مطلوب"} 
        }
    });
    $(".blood-update-validation").validate({
        rules: {
            uBloodName:{
                required: true 
            }
        }, messages:{
            uBloodName:{required: "هذا الحق مطلوب"}
        }
    });
    $(".blood-delete-validation").validate({
        rules: {
            deletedBlood:{
                required: true 
            }
        }, messages:{
            deletedBlood:{required: "هذا الحق مطلوب"}
        }
    });
});