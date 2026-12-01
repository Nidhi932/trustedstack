(function(){
  const fileNameDropdown = document.querySelector("#file-name-dropdown");
  const jsonContentTextareas = document.querySelectorAll(".json-textareas");
  const jsonFileLinkAnchor = document.querySelector(".json-file-link");
  const prettifyButton = document.querySelector(".prettify-btn");
  const submitButton = document.querySelector("#submit-btn");
  const jsonErrorMsg = document.querySelector(".json-msg");
  const directoryCheckbox = document.querySelector("#is-directory-checkbox");
  const pathInputContainer = document.querySelector(".path-input");
  const toast = document.querySelector(".toast");
  const closeToastButton = document.querySelector(".close-toast");
  let toastCloseTimeout = null;
  let id = "new-json-file-content";
  const adminAjaxURL = jewp_globals.admin_url;
  const formSubmitBtn = document.querySelector('.create-new-file')
  const updateFileBtn = document.querySelector('.update-file-btn')
  const createNewFileForm = document.querySelector('#add-new-json-file-form');
  const updateFileForm = document.querySelector('#update-json-file')
  const nonce = jewp_globals.json_files_editor_nonce;
  const formActionMap = {
    'createNewFile': 'handle_create_new_json_file',
    'updateFile': 'handle_json_file_update',
    'rollbackFile': 'handle_json_file_rollback'
  }
  const rollbackButton = document.querySelector('.rollback-btn');

  /**
  * This function prettifies the JSON
  * @param {String} jsonString
  * @returns {String}
  */
  const prettifyJSON = (jsonString) => {
    // pass whitespace trimmed string
    try {
      const jsonObject = JSON.parse(jsonString);
      const prettyJSON = JSON.stringify(jsonObject, null, 2);
      submitButton.removeAttribute("disabled");
      jsonErrorMsg.classList.remove("error");
      jsonErrorMsg.classList.add("valid");
      jsonErrorMsg.textContent = "JSON Validated Successfully!";
      return prettyJSON;
    } catch (error) {
      // Handle JSON parsing errors here
      jsonErrorMsg.classList.add("error");
      jsonErrorMsg.classList.remove("valid");
      jsonErrorMsg.innerHTML = error.message;
      submitButton.setAttribute("disabled", true);
      return "";
    }
  };

  const activateToast = (className, message, reloadOnSuccess = false) => {
    toast.style.display='flex';
    toast.classList.add(className);
    toast.querySelector(".toast-message").innerText = message;
    toastCloseTimeout = setTimeout(() => {
      toast.style.display = "none"
      toast.classList.remove(className);
      clearTimeout(toastCloseTimeout);
      if(reloadOnSuccess) window.location.reload();
    }, 3000);
  }

  const toggleFilePathInput = () => {
    if (directoryCheckbox.checked) {
      pathInputContainer.style.display = "flex";
      pathInputContainer
        .querySelector("#file-path-input")
        .removeAttribute("disabled");
    } else {
      pathInputContainer.style.display = "none";
      pathInputContainer
        .querySelector("#file-path-input")
        .setAttribute("disabled", true);
    }
  }

  const clearInputFields = () => {
    directoryCheckbox.checked = false;
    toggleFilePathInput();
    let input = document.querySelector("#file-name-input");
    input.value = '';
    input = document.querySelector("#file-path-input");
    input.value = '';
    jsonContentTextareas.forEach(textarea => textarea.value = "");
  }

  const isJSONFileNameValid = () => {
    const regex = /^_*[a-zA-Z0-9]+([_\-.]*[a-zA-Z0-9]+_*)*\.json$/;
    const fileInputName = document.querySelector("#file-name-input").value;
    if(!fileInputName){
      activateToast("fail", "JSON file name is required!");
      return false;
    }else{
      if(regex.test(fileInputName)){
        return true;
      }else{
        activateToast("fail", "JSON file name is Invalid.");
        return false;
      }
    }
  }
  const isJSONFilePathValid = () => {
    let fileNamePathInput = document.querySelector("#file-path-input");
    const regex = /^(\/{0,1}[a-zA-Z0-9]+)+([a-zA-Z0-9]*[_\-]*[a-zA-Z0-9]+\/{0,1})+$/;
    if(fileNamePathInput.value){
      if(regex.test(fileNamePathInput.value)){
        return true;
        }else{
        activateToast("fail", "File path is Invalid!")
        return false;
      }
    }
    else{
      activateToast("fail", "File Path is required!");
      return false;
    }
  }

  const renderRequiredTextArea = () => {
    const selectedOption =
      fileNameDropdown?.options[fileNameDropdown.selectedIndex];
    if (selectedOption) {
      id = selectedOption.getAttribute("data-id");
      // Setting link to Json file.
      jsonFileLinkAnchor.innerText = `${document.location.origin}${selectedOption.value}`;
      jsonFileLinkAnchor.href = `${document.location.origin}${selectedOption.value}`;
    }
    if(rollbackButton.hasAttribute("disabled")){
      rollbackButton.removeAttribute('disabled');
    }
    jsonContentTextareas.forEach((textarea) => {
      textarea.addEventListener("input", () => {
        textarea.style.height = "auto";
        textarea.style.height = `${textarea.scrollHeight + 10}px`;
        if (!submitButton.hasAttribute("disabled"))
          submitButton.setAttribute("disabled", true);
      });
      // For Editor menu: since selected option will be present only if the dropdown is present
      if (selectedOption) {
        if (textarea.id === id) {
          textarea.parentElement.style.display = "block";
          textarea.style.display = "block";
          textarea.removeAttribute("disabled");
          let formattedJSON = prettifyJSON(textarea.value.trim());
          if (formattedJSON) textarea.value = formattedJSON;
        } else {
          textarea.style.display = "none";
          textarea.parentElement.style.display = "none";
          textarea.setAttribute("disabled", true);
        }
      }
    });
  };

  const renderRollbackTextArea = (data)=>{
    const selectedOption = fileNameDropdown?.options[fileNameDropdown.selectedIndex];
    if (selectedOption) {
      id = selectedOption.getAttribute("data-id");
    }
    jsonContentTextareas.forEach((textarea) => {
      textarea.addEventListener("input", () => {
        textarea.style.height = "auto";
        textarea.style.height = `${textarea.scrollHeight + 10}px`;
      });
      // For Editor menu: since selected option will be present only if the dropdown is present
      if (selectedOption) {
        if (textarea.id === id) {
          textarea.parentElement.style.display = "block";
          textarea.style.display = "block";
          textarea.removeAttribute("disabled");
          let formattedJSON = prettifyJSON(data);
          if (formattedJSON) textarea.value = formattedJSON;
        } else {
          textarea.style.display = "none";
          textarea.parentElement.style.display = "none";
          textarea.setAttribute("disabled", true);
        }
      }
    });
    fileNameDropdown.setAttribute('disabled','disabled');
    updateFileBtn.setAttribute('disabled','disabled');
  }

  const handleCreateNewFile = async (e) => {
    e.preventDefault();
    const formData = new FormData(createNewFileForm);

    let newJsonContentTextArea = document.querySelector("#new-json-file-content");
    if(!isJSONFileNameValid() || (directoryCheckbox.checked && !isJSONFilePathValid())){
      return;
    }
    if(!newJsonContentTextArea.value){
      activateToast("fail", "JSON Content is required!");
      return;
    }

    if(nonce){
      formSubmitBtn.setAttribute('disabled','disabled');
      formData.set('json_file_editor_nonce',nonce)
      formData.set('action',formActionMap.createNewFile)
      let data = {
        'method': 'POST',
        'body': formData
      }
      const submitResponse = await fetch(adminAjaxURL,data);
      const responseData = await submitResponse.json();
      if(responseData.success){
        clearInputFields();
        activateToast("success", `${responseData.data.message} Please Reload.`, true);
        formSubmitBtn.removeAttribute('disabled');
      }else{
        activateToast("fail", responseData.data.message);
        formSubmitBtn.removeAttribute('disabled');
      }
    } else {
      activateToast("fail", 'Nonce Verification Failed!!!');
      formSubmitBtn.removeAttribute('disabled');
    }
  }

  const handleJSONFileUpdate = async (e) => {
    e.preventDefault();
    if(fileNameDropdown.hasAttribute("disabled")){
      fileNameDropdown.removeAttribute('disabled');
    }
    const formData = new FormData(updateFileForm);
    if(nonce){
      updateFileBtn.setAttribute('disabled','disabled');
      formData.set('json_file_editor_nonce',nonce)
      formData.set('action',formActionMap.updateFile)
      let data = {
        'method': 'POST',
        'body': formData
      }
      let getConfirmation = window.confirm("This will update existing JSON file!");
      if(!getConfirmation) return;
      const submitResponse = await fetch(adminAjaxURL,data);
      const responseData = await submitResponse.json();
      if(responseData.success){
        activateToast("success",  `${responseData.data.message} Please Reload.`, true);
        updateFileBtn.removeAttribute('disabled');
      } else {
        activateToast("fail", responseData.data.message);
        updateFileBtn.removeAttribute('disabled');
      }
    } else {
      activateToast("fail", 'Nonce Verification Failed!!!');
      updateFileBtn.removeAttribute('disabled');
    }
  }

  const handleJSONFileRollback = async (e) => {
    e.preventDefault();
    const formData = new FormData(updateFileForm);
    if(nonce){
      rollbackButton.setAttribute('disabled','disabled');
      formData.set('json_file_editor_nonce',nonce)
      formData.set('action',formActionMap.rollbackFile)
      let data = {
        'method': 'POST',
        'body': formData
      }
      let getConfirmation = window.confirm("Below JSON field will be updated as per Backup content! Are you sure?");
      if(!getConfirmation){
        rollbackButton.removeAttribute('disabled');
        return;
      }
      const submitResponse = await fetch(adminAjaxURL,data);
      const responseData = await submitResponse.json();
      if(responseData.success){
        activateToast("success", responseData.data.message);
        renderRollbackTextArea(responseData.data.fileData);
      } else {
        activateToast("fail", responseData.data.message);
        rollbackButton.removeAttribute('disabled');
      }
    } else {
      activateToast("fail", 'Nonce Verification Failed!!!');
      rollbackButton.removeAttribute('disabled');
    }
  }

  document.addEventListener("DOMContentLoaded", renderRequiredTextArea);
  fileNameDropdown?.addEventListener("change", renderRequiredTextArea);
  directoryCheckbox?.addEventListener("change", toggleFilePathInput);
  prettifyButton.addEventListener("click", (e) => {
    e.preventDefault();
    let requiredTextarea = document.getElementById(id);
    let formattedJSON = prettifyJSON(requiredTextarea.value.trim());
    if (formattedJSON) requiredTextarea.value = formattedJSON;
  });

  closeToastButton?.addEventListener("click", () => {toast.style.display = "none"; toast.classList.remove("success", "fail");clearTimeout(toastCloseTimeout)})
  formSubmitBtn?.addEventListener('click', handleCreateNewFile);
  updateFileBtn?.addEventListener('click', handleJSONFileUpdate);
  rollbackButton?.addEventListener("click", handleJSONFileRollback)
})()