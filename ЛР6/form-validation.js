document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('jobForm');
    const submitBtn = document.getElementById('submitBtn');
    const resetBtn = document.getElementById('resetBtn');
    const resultContainer = document.getElementById('resultContainer');
    const resultData = document.getElementById('resultData');

    // Валидация при отправке формы
    submitBtn.addEventListener('click', function(e) {
        e.preventDefault();
        if (validateForm()) {
            displayResults();
            form.reset();
            clearValidationStyles();
        }
    });

    // Сброс формы
    resetBtn.addEventListener('click', function() {
        clearValidationStyles();
        resultContainer.style.display = 'none';
    });

    // Функция валидации всей формы
    function validateForm() {
        let isValid = true;
        
        // Очистка предыдущих ошибок
        clearErrorMessages();
        clearValidationStyles();

        // Валидация обязательных полей
        if (!validateRequiredField('surname', 'Фамилия обязательна для заполнения')) isValid = false;
        if (!validateRequiredField('name', 'Имя обязательно для заполнения')) isValid = false;
        if (!validateRequiredField('birthdate', 'Дата рождения обязательна для заполнения')) isValid = false;
        if (!validateGender()) isValid = false;
        if (!validateEmail()) isValid = false;
        if (!validatePhone()) isValid = false;
        if (!validateRequiredField('level', 'Уровень C++ обязателен для выбора')) isValid = false;
        if (!validateExperience()) isValid = false;
        if (!validateResume()) isValid = false;
        if (!validateCheckbox('agreement1', 'agreement1Error', 'Необходимо дать согласие на обработку данных')) isValid = false;
        if (!validateCheckbox('agreement2', 'agreement2Error', 'Необходимо подтвердить достоверность информации')) isValid = false;

        // Валидация необязательных полей (только если заполнены)
        validateOptionalField('patronymic');
        validateOptionalField('city');
        validateSalary();
        validateAdditional();

        return isValid;
    }

    // Валидация обязательных текстовых полей
    function validateRequiredField(fieldId, errorMessage) {
        const field = document.getElementById(fieldId);
        const value = field.value.trim();
        
        if (value === '') {
            showError(fieldId + 'Error', errorMessage);
            field.classList.add('error');
            return false;
        }
        
        field.classList.add('valid');
        return true;
    }

    // Валидация email
    function validateEmail() {
        const email = document.getElementById('email');
        const emailValue = email.value.trim();
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        
        if (emailValue === '') {
            showError('emailError', 'Email обязателен для заполнения');
            email.classList.add('error');
            return false;
        }
        
        if (!emailRegex.test(emailValue)) {
            showError('emailError', 'Введите корректный email адрес');
            email.classList.add('error');
            return false;
        }
        
        email.classList.add('valid');
        return true;
    }

    // Валидация телефона
    function validatePhone() {
        const phone = document.getElementById('phone');
        const phoneValue = phone.value.trim();
        const phoneRegex = /^(\+7|8)[\s\-]?\(?[0-9]{3}\)?[\s\-]?[0-9]{3}[\s\-]?[0-9]{2}[\s\-]?[0-9]{2}$/;
        
        if (phoneValue === '') {
            showError('phoneError', 'Телефон обязателен для заполнения');
            phone.classList.add('error');
            return false;
        }
        
        if (!phoneRegex.test(phoneValue.replace(/\s/g, ''))) {
            showError('phoneError', 'Введите корректный номер телефона (формат: +7 XXX XXX XX XX)');
            phone.classList.add('error');
            return false;
        }
        
        phone.classList.add('valid');
        return true;
    }

    // Валидация пола
    function validateGender() {
        const genderElements = document.getElementsByName('gender');
        let isSelected = false;
        
        for (let element of genderElements) {
            if (element.checked) {
                isSelected = true;
                break;
            }
        }
        
        if (!isSelected) {
            showError('genderError', 'Выберите пол');
            return false;
        }
        
        return true;
    }

    // Валидация опыта работы
    function validateExperience() {
        const experience = document.getElementById('experience');
        const experienceValue = experience.value.trim();
        
        if (experienceValue === '') {
            showError('experienceError', 'Опыт работы обязателен для заполнения');
            experience.classList.add('error');
            return false;
        }
        
        const expNum = parseInt(experienceValue);
        if (isNaN(expNum) || expNum < 0 || expNum > 50) {
            showError('experienceError', 'Опыт работы должен быть числом от 0 до 50 лет');
            experience.classList.add('error');
            return false;
        }
        
        experience.classList.add('valid');
        return true;
    }

    // Валидация резюме
    function validateResume() {
        const resume = document.getElementById('resume');
        
        if (resume.files.length === 0) {
            showError('resumeError', 'Необходимо прикрепить резюме');
            resume.classList.add('error');
            return false;
        }
        
        const file = resume.files[0];
        const allowedTypes = ['application/pdf', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'];
        const maxSize = 5 * 1024 * 1024; // 5MB
        
        if (!allowedTypes.includes(file.type)) {
            showError('resumeError', 'Разрешены только файлы PDF, DOC, DOCX');
            resume.classList.add('error');
            return false;
        }
        
        if (file.size > maxSize) {
            showError('resumeError', 'Размер файла не должен превышать 5MB');
            resume.classList.add('error');
            return false;
        }
        
        resume.classList.add('valid');
        return true;
    }

    // Валидация чекбоксов
    function validateCheckbox(checkboxId, errorId, errorMessage) {
        const checkbox = document.getElementById(checkboxId);
        
        if (!checkbox.checked) {
            showError(errorId, errorMessage);
            return false;
        }
        
        return true;
    }

    // Валидация зарплаты (необязательное поле)
    function validateSalary() {
        const salary = document.getElementById('salary');
        const salaryValue = salary.value.trim();
        
        if (salaryValue !== '') {
            const salaryNum = parseInt(salaryValue);
            if (isNaN(salaryNum) || salaryNum < 0) {
                showError('salaryError', 'Зарплата должна быть положительным числом');
                salary.classList.add('error');
                return false;
            }
            salary.classList.add('valid');
        }
        
        return true;
    }

    // Валидация дополнительной информации
    function validateAdditional() {
        const additional = document.getElementById('additional');
        const additionalValue = additional.value.trim();
        
        if (additionalValue.length > 1000) {
            showError('additionalError', 'Дополнительная информация не должна превышать 1000 символов');
            additional.classList.add('error');
            return false;
        }
        
        if (additionalValue !== '') {
            additional.classList.add('valid');
        }
        
        return true;
    }

    // Валидация необязательных полей
    function validateOptionalField(fieldId) {
        const field = document.getElementById(fieldId);
        const value = field.value.trim();
        
        if (value !== '') {
            field.classList.add('valid');
        }
    }

    // Показать сообщение об ошибке
    function showError(errorElementId, message) {
        const errorElement = document.getElementById(errorElementId);
        errorElement.textContent = message;
    }

    // Очистить все сообщения об ошибках
    function clearErrorMessages() {
        const errorElements = document.querySelectorAll('.error-message');
        errorElements.forEach(element => {
            element.textContent = '';
        });
    }

    // Очистить стили валидации
    function clearValidationStyles() {
        const fields = document.querySelectorAll('input, select, textarea');
        fields.forEach(field => {
            field.classList.remove('error', 'valid');
        });
    }

    // Отображение результатов
    function displayResults() {
        const formData = new FormData(form);
        
        let skills = [];
        document.querySelectorAll('input[name="skills"]:checked').forEach(checkbox => {
            skills.push(checkbox.value);
        });

        let gender = '';
        const genderElements = document.getElementsByName('gender');
        for (let element of genderElements) {
            if (element.checked) {
                gender = element.value === 'male' ? 'Мужской' : 'Женский';
                break;
            }
        }

        resultData.innerHTML = `
            <p><strong>Фамилия:</strong> ${document.getElementById('surname').value}</p>
            <p><strong>Имя:</strong> ${document.getElementById('name').value}</p>
            <p><strong>Отчество:</strong> ${document.getElementById('patronymic').value || 'Не указано'}</p>
            <p><strong>Дата рождения:</strong> ${document.getElementById('birthdate').value}</p>
            <p><strong>Пол:</strong> ${gender}</p>
            <p><strong>Email:</strong> ${document.getElementById('email').value}</p>
            <p><strong>Телефон:</strong> ${document.getElementById('phone').value}</p>
            <p><strong>Город:</strong> ${document.getElementById('city').value || 'Не указан'}</p>
            <p><strong>Уровень C++:</strong> ${document.getElementById('level').value}</p>
            <p><strong>Опыт работы:</strong> ${document.getElementById('experience').value} лет</p>
            <p><strong>Навыки:</strong> ${skills.length > 0 ? skills.join(', ') : 'Не указаны'}</p>
            <p><strong>Резюме:</strong> ${document.getElementById('resume').files[0]?.name || 'Не загружено'}</p>
            <p><strong>Ожидаемая зарплата:</strong> ${document.getElementById('salary').value ? document.getElementById('salary').value + ' руб.' : 'Не указана'}</p>
            <p><strong>Дополнительная информация:</strong> ${document.getElementById('additional').value || 'Не указана'}</p>
            <p><strong>Согласия получены:</strong> Да</p>
        `;

        resultContainer.style.display = 'block';
        resultContainer.scrollIntoView({ behavior: 'smooth' });
    }

    // Реальная валидация на лету (по мере ввода)
    const fieldsToValidate = ['surname', 'name', 'patronymic', 'email', 'phone', 'city', 'experience', 'salary', 'additional'];
    
    fieldsToValidate.forEach(fieldId => {
        const field = document.getElementById(fieldId);
        if (field) {
            field.addEventListener('blur', function() {
                validateFieldOnBlur(fieldId);
            });
        }
    });

    function validateFieldOnBlur(fieldId) {
        switch(fieldId) {
            case 'email':
                validateEmail();
                break;
            case 'phone':
                validatePhone();
                break;
            case 'experience':
                validateExperience();
                break;
            case 'salary':
                validateSalary();
                break;
            case 'additional':
                validateAdditional();
                break;
            default:
                const field = document.getElementById(fieldId);
                const value = field.value.trim();
                if (value === '' && fieldId !== 'patronymic' && fieldId !== 'city') {
                    field.classList.add('error');
                } else {
                    field.classList.add('valid');
                }
                break;
        }
    }
});