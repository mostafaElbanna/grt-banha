$(document).ready(function(){
   $(".labs-add-validation").validate({
        rules: {
            labsMap:{
                required: true 
            },
            labsName:{
                required: true 
            },
            labsAdd:{
                required: true 
            },
            labsPhone1:{
                required: true 
            },
            labsPhone2:{
                required: true 
            },
            labsDesc:{
                required: true 
            },
            labsDates:{
                required: true 
            },
            labsLoc:{
                required: true 
            }
        }, messages:{
            labsMap:{required: "هذا الحق مطلوب"}, 
            labsName:{required: "هذا الحق مطلوب"},
            labsAdd:{required: "هذا الحق مطلوب"},
            labsPhone1:{required: "هذا الحق مطلوب"},
            labsPhone2:{required: "هذا الحق مطلوب"} ,
            labsDesc:{required: "هذا الحق مطلوب"} ,
            labsLoc:{required: "هذا الحق مطلوب"} ,
            labsDates:{required: "هذا الحق مطلوب"} 
        }
    });
    $(".labs-update-validation").validate({
        rules: {
            uLabsName:{
                required: true 
            }
        }, messages:{
            uLabsName:{required: "هذا الحق مطلوب"}
        }
    });
    $(".labs-delete-validation").validate({
        rules: {
            deletedLabs:{
                required: true 
            }
        }, messages:{
            deletedLabs:{required: "هذا الحق مطلوب"}
        }
    });
});