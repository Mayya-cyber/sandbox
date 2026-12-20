let form = document.getElementById("reg_form");

form.addEventListener("submit", function(event){
    event.preventDefault(); 

    let errors = document.querySelectorAll(".error-text");

    if(errors.length){
        Array.from(errors).forEach((errorSpan) => {
            errorSpan.parentElement.classList.remove("error");
            errorSpan.remove();
        })
    }

    let hasError = false;

    let nameInput = document.querySelector("#name");
    let emailInput = document.querySelector("#email");
    let phoneInput = document.querySelector("#phone");
    let aboutInput = document.querySelector("#about");
    let educationInput = document.querySelector("#education");

    let fields = [nameInput, emailInput, phoneInput, aboutInput, educationInput];

    fields.forEach((field) => {
        if(field.value == ""){
            let span = document.createElement("span");
            span.className = "error-text";
            span.innerText = "Заполните поле";
            field.parentElement.appendChild(span);
            field.parentElement.classList.add("error");
            hasError = true;
        }
    });

    if(emailInput.value !== ""){
        let emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if(!emailRegex.test(emailInput.value)){
            let span = document.createElement("span");
            span.className = "error-text";
            span.innerText = "Введите корректный email";
            emailInput.parentElement.appendChild(span);
            emailInput.parentElement.classList.add("error");
            hasError = true;
        }
    }


    if(phoneInput.value !== "" && phoneInput.value.length < 7){
        let span = document.createElement("span");
        span.className = "error-text";
        span.innerText = "Телефон должен содержать не менее 7 цифр";
        phoneInput.parentElement.appendChild(span);
        phoneInput.parentElement.classList.add("error");
        hasError = true;
    }

    let sexs = ["#sex-m", "#sex-f"];

    let checked = sexs.some((radioId) => {
        return document.querySelector(radioId).checked;
    })

    if(!checked){
        let span = document.createElement("span");
        span.className = "error-text";
        span.innerText = "Выберите пол";
        document.querySelector(".form-control-radio:last-child").appendChild(span);
        document.querySelector(".form-control").classList.add("error");
        hasError = true;
    }

    let hobbies = ["#hobby-1", "#hobby-2", "#hobby-3", "#hobby-4", "#hobby-5"];

    checked = hobbies.some((checkboxId) => {
        return document.querySelector(checkboxId).checked;
    })

    if(!checked){
        let span = document.createElement("span");
        span.className = "error-text";
        span.innerText = "Выберите хотя бы одно хобби";
        document.querySelector(".form-control-check:last-child").appendChild(span);
        document.querySelector(".form-control").classList.add("error");
        hasError = true;
    }

    if(!hasError){
        let div = document.querySelector(".result");


        div.innerHTML = '<h3>Данные формы:</h3>';

        div.innerHTML += `<p><strong>Имя:</strong> ${nameInput.value}</p>`;
        div.innerHTML += `<p><strong>Email:</strong> ${emailInput.value}</p>`;
        div.innerHTML += `<p><strong>Телефон:</strong> ${phoneInput.value}</p>`;
        div.innerHTML += `<p><strong>Образование:</strong> ${educationInput.value}</p>`;
        
        if(document.querySelector("#sex-m").checked){
            div.innerHTML += `<p><strong>Пол:</strong> ${document.querySelector("#sex-m").value}</p>`;
        } else if(document.querySelector("#sex-f").checked){
            div.innerHTML += `<p><strong>Пол:</strong> ${document.querySelector("#sex-f").value}</p>`;
        } 

        let hobbyValue = [];

        hobbies.forEach((hobby) => {
            if(document.querySelector(hobby).checked){
                hobbyValue.push(document.querySelector(hobby).value);
            }
        })

        div.innerHTML += `<p><strong>Хобби:</strong> ${hobbyValue.join(", ")}</p>`;
        div.innerHTML += `<p><strong>О себе:</strong> ${aboutInput.value}</p>`;

        this.reset(); 
        
       
        div.scrollIntoView({ behavior: 'smooth' });
    }
})