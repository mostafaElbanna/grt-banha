$(document).ready(function(){
   $(".pharma-add-validation").validate({
        rules: {
            pharmaMap:{
                required: true 
            },
            pharmaName:{
                required: true 
            },
            pharmaAdd:{
                required: true 
            },
            pharmaPhone1:{
                required: true 
            },
            pharmaPhone2:{
                required: true 
            },
            pharmaDates:{
                required: true 
            },
            pharmaLoc:{
                required: true 
            }
        }, messages:{
            pharmaMap:{required: "هذا الحق مطلوب"}, 
            pharmaName:{required: "هذا الحق مطلوب"},
            pharmaAdd:{required: "هذا الحق مطلوب"},
            pharmaPhone1:{required: "هذا الحق مطلوب"},
            pharmaDates:{required: "هذا الحق مطلوب"},
            pharmaLoc:{required: "هذا الحق مطلوب"},
            pharmaPhone2:{required: "هذا الحق مطلوب"}
        }
    });
    $(".pharma-update-validation").validate({
        rules: {
            uPharmaName:{
                required: true 
            }
        }, messages:{
            uPharmaName:{required: "هذا الحق مطلوب"}
        }
    });
    $(".pharma-delete-validation").validate({
        rules: {
            deletedPharma:{
                required: true 
            }
        }, messages:{
            deletedPharma:{required: "هذا الحق مطلوب"}
        }
    });
});