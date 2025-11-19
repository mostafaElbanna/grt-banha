$(document).ready(function(){
   $(".hospitals-add-validation").validate({
        rules: {
            hosSpecefic:{
                required: true 
            },
            hosMap:{
                required: true 
            },
            hosDesc:{
                required: true 
            },
            hosName:{
                required: true 
            },
            hosAdd:{
                required: true 
            },
            hosPhone1:{
                required: true 
            },
            hosPhone2:{
                required: true 
            },
            hosType:{
                required: true 
            },
            hosLoc:{
                required: true 
            }
        }, messages:{
            hosSpecefic:{required: "هذا الحق مطلوب"}, 
            hosMap:{required: "هذا الحق مطلوب"},
            hosDesc:{required: "هذا الحق مطلوب"},
            hosName:{required: "هذا الحق مطلوب"},
            hosAdd:{required: "هذا الحق مطلوب"} ,
            hosPhone1:{required: "هذا الحق مطلوب"} ,
            hosType:{required: "هذا الحق مطلوب"} ,
            hosLoc:{required: "هذا الحق مطلوب"} ,
            hosPhone2:{required: "هذا الحق مطلوب"} 
        }
    });
    $(".hospitals-update-validation").validate({
        rules: {
            uHosName:{
                required: true 
            }
        }, messages:{
            uHosName:{required: "هذا الحق مطلوب"}
        }
    });
    $(".hospitals-delete-validation").validate({
        rules: {
            deletedHos:{
                required: true 
            }
        }, messages:{
            deletedHos:{required: "هذا الحق مطلوب"}
        }
    });
});

