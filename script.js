function alterarCampos(){

    let forma = document.getElementById("forma").value;

    let campos = document.getElementById("campos");

    campos.innerHTML = "";

    if(forma == 1){

        campos.innerHTML += `
            <input type="number" step="0.01"
            name="medida1"
            placeholder="Lado">
        `;
    }

    if(forma == 2){

        campos.innerHTML += `
            <input type="number" step="0.01"
            name="medida1"
            placeholder="Base">

            <input type="number" step="0.01"
            name="medida2"
            placeholder="Altura">
        `;
    }

    if(forma == 3){

        campos.innerHTML += `
            <input type="number" step="0.01"
            name="medida1"
            placeholder="Base">

            <input type="number" step="0.01"
            name="medida2"
            placeholder="Altura">
        `;
    }

    if(forma == 4){

        campos.innerHTML += `
            <input type="number" step="0.01"
            name="medida1"
            placeholder="Raio">
        `;
    }

    if(forma == 5){

        campos.innerHTML += `
            <input type="number" step="0.01"
            name="medida1"
            placeholder="Base Maior">

            <input type="number" step="0.01"
            name="medida2"
            placeholder="Base Menor">

            <input type="number" step="0.01"
            name="medida3"
            placeholder="Altura">
        `;
    }
}