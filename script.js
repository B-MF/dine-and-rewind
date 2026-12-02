// PROFILE PAGE
// Deleting account
const deleteAcc = document.querySelector("#delete-acc");
const deleteModal = document.querySelector("#delete-modal");
const closeDelete = document.querySelector("#close-delete");
const deleteConfirm = document.querySelector("delete-confirm");

deleteAcc.addEventListener("click", function(){
    deleteModal.showModal();
})
closeDelete.addEventListener("click", function(){
    deleteModal.close();
})

// PASSPORT
//Stamp Code
const codeBtn = document.querySelector(".code-btn");
const codeModal = document.querySelector("#code-modal");
const codeClose = document.querySelector("#close-code");

// [] PASSCODE FUNCTIONALITY
//If the code button is pressed, let it open up a text input for a passcode. 
//Verify the code submitted matches the location's passcode 
//(can upgrade passcode to a receipt based seed for each business destination)
// if they match, show the hidden stamp
// and replace the code button with the seed number inputted

codeBtn.addEventListener("click",function(){
    codeModal.showModal();
})
codeClose.addEventListener("click", function(){
    codeModal.close();
})



// query string method - GET - like error example - display message
//?status=logout OR account deleted

//linking table for photos 

//place-id stores the location
//image-alt
//image-url

//Carasoulle - javascript 
//javascript handles after page load
