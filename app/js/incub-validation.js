$(document).ready(function(){
   $(".incub-add-validation").validate({
        rules: {
            incubMap:{
                required: true 
            },
            incubName:{
                required: true 
            },
            incubAdd:{
                required: true 
            },
            incubPhone1:{
                required: true 
            },
            incubPhone2:{
                required: true 
            },
            incubDesc:{
                required: true 
            },
            incubDates:{
                required: true 
            },
            incubLoc:{
                required: true 
            }
        }, messages:{
            incubMap:{required: "هذا الحق مطلوب"}, 
            incubName:{required: "هذا الحق مطلوب"},
            incubAdd:{required: "هذا الحق مطلوب"},
            incubPhone1:{required: "هذا الحق مطلوب"},
            incubPhone2:{required: "هذا الحق مطلوب"} ,
            incubDesc:{required: "هذا الحق مطلوب"} ,
            incubLoc:{required: "هذا الحق مطلوب"} ,
            incubDates:{required: "هذا الحق مطلوب"} 
        }
    });
    $(".incub-update-validation").validate({
        rules: {
            uIncubName:{
                required: true 
            }
        }, messages:{
            uIncubName:{required: "هذا الحق مطلوب"}
        }
    });
    $(".incub-delete-validation").validate({
        rules: {
            deletedIncub:{
                required: true 
            }
        }, messages:{
            deletedIncub:{required: "هذا الحق مطلوب"}
        }
    });
});