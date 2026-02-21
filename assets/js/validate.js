function validateForm() {
    const name = document.querySelector('#njName'),
        cName = document.querySelector('#njCName'),
        email = document.querySelector('#njEmail'),
        num = document.querySelector('#njNum'),
        product = document.querySelector('#njPro'),
        state = document.querySelector('#njState'),
        nameRegex = /[a-zA-Z0-9\.\,\'\s]/g,
        numberRegex = /[0-9]/g;

    const nameVal = name.value.trim(),
        comVal = cName.value.trim(),
        emailVal = email.value.trim(),
        numVal = num.value,
        productVal = product.value.trim(),
        stateVal = state.value.trim();

    // validate name 
    if (nameVal !== "") {
        name.style.setProperty("border-color", "#eee");
        let validName = nameVal.match(nameRegex);
        let fvalue = validName ? validName.join("") : "";
        name.value = fvalue;
    } else {
        name.style.setProperty("border-color", "red");
    }

    // validate company name 
    if (comVal !== "") {
        cName.style.setProperty("border-color", "#eee");
        let validComname = comVal.match(nameRegex);
        let fvalue = validComname ? validComname.join("") : "";
        cName.value = fvalue;
    } else {
        cName.style.setProperty("border-color", "red");
    }

    // validate email 
    if (emailVal !== "") {
        email.style.setProperty("border-color", "#eee");
    } else {
        email.style.setProperty("border-color", "red");
    }

    // validate number 
    if (numVal !== "") {
        num.style.setProperty("border-color", "#eee");
        let validNum = numVal.match(numberRegex);
        let fvalue = validNum ? validNum.join("") : "";
        num.value = fvalue;
    } else {
        num.style.setProperty("border-color", "red");
    }

    // validate product 
    if (productVal !== "") {
        product.style.setProperty("border-color", "#eee");
        let validProduct = productVal.match(numberRegex);
    } else {
        product.style.setProperty("border-color", "red");
    }

    // validate state 
    if (stateVal !== "") {
        state.style.setProperty("border-color", "#eee");
    } else {
        state.style.setProperty("border-color", "red");
    }
}