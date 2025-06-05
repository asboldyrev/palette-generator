import { useAlertsStore } from "@app/stores/alerts"
import { useValidateErrors } from "@app/stores/validate-errors"

/**
 * Преобразует объект в FormData
 * @param {Object} obj - Объект для преобразования
 * @param {FormData} formData - Существующий объект FormData
 * @param {string|null} namespace - Namespace для вложенных объектов
 */
function objectToFormData(obj, formData = new FormData(), namespace = null) {
    for (let propertyName in obj) {
        if (Object.prototype.hasOwnProperty.call(obj, propertyName)) {
            const formKey = namespace ? `${namespace}[${propertyName}]` : propertyName;

            if (obj[propertyName] instanceof Date) {
                formData.append(formKey, obj[propertyName].toISOString());
            }
            else if (obj[propertyName] instanceof File) {
                formData.append(formKey, obj[propertyName]);
            }
            else if (Array.isArray(obj[propertyName])) {
                obj[propertyName].forEach((element, index) => {
                    if (element instanceof File) {
                        formData.append(`${formKey}[]`, element);
                    } else {
                        const arrayKey = `${formKey}[${index}]`;
                        if (typeof element === 'object' && element !== null) {
                            objectToFormData(element, formData, arrayKey);
                        } else {
                            formData.append(arrayKey, element);
                        }
                    }
                });
            }
            else if (typeof obj[propertyName] === 'object' && obj[propertyName] !== null) {
                objectToFormData(obj[propertyName], formData, formKey);
            }
            else {
                formData.append(formKey, obj[propertyName] === null ? '' : obj[propertyName]);
            }
        }
    }
    return formData;
}

/**
 * Отправляет запрос на сервер
 * @param {string} uri - URL для запроса
 * @param {Object} body - Данные для отправки
 * @param {Object} files - Объект с файлами, где ключ - name инпута, значение - файл или массив файлов
 * @returns {Promise<any>}
 */
export default async function request(uri, body = {}, files = null) {
    const formData = new FormData();

    // Добавляем данные из body в FormData
    objectToFormData(body, formData);

    // Добавляем файлы, если они есть
    if (files) {
        for (const [inputName, fileData] of Object.entries(files)) {
            if (Array.isArray(fileData)) {
                fileData.forEach(file => {
                    formData.append(`${inputName}[]`, file);
                });
            } else {
                formData.append(inputName, fileData);
            }
        }
    }

    const data = {
        method: 'post',
        headers: {
            'Accept': 'application/json',
            // Не указываем Content-Type, браузер сам установит правильный с boundary для FormData
        },
        body: formData
    };

    const alertStore = useAlertsStore();
    const validateErrorsStore = useValidateErrors();

    try {
        const response = await fetch(uri, data);
        const jsonResponse = await response.json();

        // Обработка различных типов сообщений из ответа
        const messageTypes = ['error', 'message', 'info', 'success', 'warning'];

        messageTypes.forEach(type => {
            if (jsonResponse?.[type]) {
                alertStore.addAlert(type === 'message' ? 'danger' : type, jsonResponse[type]);
                delete jsonResponse[type];
            }
        });

        // Обработка ошибок валидации
        if (jsonResponse?.errors) {
            validateErrorsStore.setErrors(jsonResponse.errors);
            delete jsonResponse.errors;
        }

        return Object.keys(jsonResponse).length === 0 ? '' : jsonResponse;
    } catch (error) {
        alertStore.addAlert('danger', 'Произошла ошибка при выполнении запроса');
        throw error;
    }
}
