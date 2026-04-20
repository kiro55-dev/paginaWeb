// Lightweight client API wrapper
async function postJson(path, data) {
    const res = await fetch(path, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(data)
    });
    const json = await res.json().catch(() => null);
    if (!res.ok) {
        const err = new Error(json && json.error ? json.error : 'Error en la petición');
        err.response = json;
        throw err;
    }
    return json;
}

const API = {
    submitFormulario: (data) => postJson('/api/formulario.php', data),
    login: (data) => postJson('/api/login.php', data),
    verifyPhone: (telefono) => postJson('/api/verifyPhone.php', { telefono })
};

window.API = API;
