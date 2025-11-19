// add funcion ..
function addSection(){
    var managersContent = document.getElementsByClassName("managers-content")[0];
    managersContent.style.display = "none";
    var controllersAdd = document.getElementsByClassName("controller")[0];
    controllersAdd.style.display = "block";
}

// update funcion ..
function updateSection(){
    var managersContent = document.getElementsByClassName("managers-content")[0];
    managersContent.style.display = "none";
    var controllersUpdate = document.getElementsByClassName("controller")[1];
    controllersUpdate.style.display = "block";
}

// delete funcion ..
function deleteSection(){
    var controllersContent = document.getElementsByClassName("controllers-content")[0];
    controllersContent.style.display = "none";
    var controllersDelete = document.getElementsByClassName("controller")[2];
    controllersDelete.style.display = "block";
}

// add doctor funcion ..
function addHosDoc(){
    var controllersContent = document.getElementsByClassName("controllers-content")[0];
    controllersContent.style.display = "none";
    var controllersAdd = document.getElementsByClassName("controller")[3];
    controllersAdd.style.display = "block";
}

// update doctor funcion ..
function updateHosDoc(){
    var controllersContent = document.getElementsByClassName("controllers-content")[0];
    controllersContent.style.display = "none";
    var controllersUpdate = document.getElementsByClassName("controller")[4];
    controllersUpdate.style.display = "block";
}

// delete doctor funcion ..
function deleteHosDoc(){
    var controllersContent = document.getElementsByClassName("controllers-content")[0];
    controllersContent.style.display = "none";
    var controllersDelete = document.getElementsByClassName("controller")[5];
    controllersDelete.style.display = "block";
}

// add user funcion ..
function addUser(){
    var managersContent = document.getElementsByClassName("managers-content")[0];
    managersContent.style.display = "none";
    var addUser = document.getElementsByClassName("add-user")[0];
    addUser.style.display = "block";
}

// update user funcion ..
function updateUser(){
    var managersContent = document.getElementsByClassName("managers-content")[0];
    managersContent.style.display = "none";
    var updateUser = document.getElementsByClassName("add-user")[1];
    updateUser.style.display = "block";
}

//back function ..
function backFunc(){
    var controllersAdd = document.getElementsByClassName("controller")[0]; 
    var controllersUpdate = document.getElementsByClassName("controller")[1];
    var controllersDelete = document.getElementsByClassName("controller")[2];
    controllersAdd.style.display = "none";
    controllersUpdate.style.display = "none";
    controllersDelete.style.display = "none";
    
    var controllersContent = document.getElementsByClassName("controllers-content")[0];
    controllersContent.style.display = "block";
}

//back function2 ..
function backFunc2(){
    var addUser = document.getElementsByClassName("add-user")[0];
    var updateUser = document.getElementsByClassName("add-user")[1];
    addUser.style.display = "none";
    updateUser.style.display = "none";
    
    var managersContent = document.getElementsByClassName("managers-content")[0];
    managersContent.style.display = "block";
}