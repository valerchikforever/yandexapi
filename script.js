let idSelect = null;

async function getInfo() {
    let res = await fetch('core/disk');
    let files = await res.json();
    console.log(files);
    let obj = JSON.stringify(files);

    document.querySelector('.card').innerHTML = ``
   
     
    document.querySelector('.card').innerHTML += `
        <div class="card-body">
            <pre>
                ${obj}
            </pre>
        </div>`
}

async function getAll() {
    let res = await fetch('core/files');
    let files = await res.json();
    console.log(files);
    let obj = JSON.stringify(files);

    document.querySelector('.card').innerHTML = ``
   
     
    document.querySelector('.card').innerHTML += `
        <div class="card-body">
            <pre>
                ${obj}
            </pre>
        </div>`
}

async function getAllTrash() {
    let res = await fetch('core/trash');
    let files = await res.json();
    console.log(files);
    let obj = JSON.stringify(files);

    document.querySelector('.card').innerHTML = ``
   
     
    document.querySelector('.card').innerHTML += `
        <div class="card-body">
            <pre>
                ${obj}
            </pre>
        </div>`
}

async function getLastLoad() {
    let res = await fetch('core/lastload');
    let files = await res.json();
    console.log(files);
    let obj = JSON.stringify(files);

    document.querySelector('.card').innerHTML = ``
   
     
    document.querySelector('.card').innerHTML += `
        <div class="card-body">
            <pre>
                ${obj}
            </pre>
        </div>`
}

async function getDirectory() {
    const directory = document.querySelector('#directory').value;

    const res = await fetch(`core/directory/${directory}`);
    let data = await res.json();
    console.log(data['_embedded']['items']);

    document.querySelector('.card').innerHTML = ``
    let obj = JSON.stringify(data['_embedded']['items']);
    document.querySelector('.card').innerHTML += `
        <div class="card-body">
            <pre>
                ${obj}
            </pre>
        </div>`
}

async function createDirectory() {
    const directory = document.querySelector('#createDirectory').value

    const data = {
        'title': directory
    }

    console.log(data)

    const res = await fetch(`core/create_dir/${directory}`, {method: "PUT", body: JSON.stringify(data)})
    let resData = await res.json();

    console.log(resData);

    if (resData.status === true){
        await getDirectory();
    }
}

async function uploadFile() {
    const fileInput = document.querySelector('#fileUpload');
    const file = fileInput.files[0];

    const formData = new FormData();
    formData.append('file', file);
    try {
        const res = await fetch('core/upload_file', {
            method: 'POST',
            body: formData
        });

        const text = await res.text();
        try {
            const resData = JSON.parse(text);
            if (resData.status === true) {
                alert('Файл успешно загружен! Код: ' + resData.code);
                await getAll(); 
            } else {
                alert('Ошибка: ' + (resData.message || resData.code));
            }
        } catch (e) {
            console.error('Сервер вернул не JSON:', text);
            alert('Ошибка сервера. Проверьте консоль.');
        }
    } catch (error) {
        console.error('Ошибка запроса:', error);
    }
}

async function removeDirectory(id) {
    const directory_file = document.querySelector('#directory_file').value;

    const res = await fetch(`core/directory/${directory_file}`, {method: "DELETE"})
    let data = await res.json();
    console.log(data['_embedded']['items']);

    document.querySelector('.card').innerHTML = ``
    let obj = JSON.stringify(data['_embedded']['items']);
    document.querySelector('.card').innerHTML += `
        <div class="card-body">
            <pre>
                ${obj}
            </pre>
        </div>`
}