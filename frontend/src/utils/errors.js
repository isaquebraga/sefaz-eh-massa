/**
 * Extrai uma mensagem legível de um erro do axios.
 * O backend devolve erros de validação (422) já em português, no formato
 * { message, errors: { campo: [mensagens] } }, e os demais erros como { message }.
 */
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
