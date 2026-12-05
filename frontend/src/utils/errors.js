export function getErrorMessage(error, defaultMessage = "Ocorreu um erro inesperado.") {
    if (!error?.response) {
        return "Não foi possível conectar ao servidor. Tente novamente em instantes.";
    }

    const data = error.response.data;

    if (data && typeof data.errors === "object" && data.errors !== null) {
        const primeiro = Object.values(data.errors)[0];
        if (Array.isArray(primeiro) && primeiro.length > 0) {
            return primeiro[0];
        }
    }

    if (data && typeof data.message === "string" && data.message) {
        return data.message;
    }

    return defaultMessage;
}
