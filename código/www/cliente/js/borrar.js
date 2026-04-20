const crypto = require("crypto");

function createRedsysSignature(params, order, secretKeyBase64) {
    // 1. MerchantParameters (base64)
    const merchantParams = Buffer
        .from(JSON.stringify(params))
        .toString("base64");

    // 2. Decode secret key
    const secretKey = Buffer.from(secretKeyBase64, "base64");

    // 3. Key derivation
    const keyDerivation = crypto
        .createHmac("sha256", secretKey)
        .update(order)
        .digest();

    // 4. Signature
    const signature = crypto
        .createHmac("sha256", keyDerivation)
        .update(merchantParams)
        .digest("base64");

    // 5. Base64URL
    const signatureUrlSafe = signature
        .replace(/\+/g, "-")
        .replace(/\//g, "_")
        .replace(/=+$/, "");

    return { merchantParams, signatureUrlSafe };
}

// Ejemplo de uso
const params = {
    DS_MERCHANT_AMOUNT: "1450",
    DS_MERCHANT_ORDER: "ABCD123456",
    DS_MERCHANT_MERCHANTCODE: "999008881",
    DS_MERCHANT_CURRENCY: "978",
    DS_MERCHANT_TRANSACTIONTYPE: "0",
    DS_MERCHANT_TERMINAL: "1"
};

const secretKey = "sq9i4B24kLpvk871yQWL1g==";

const { merchantParams, signatureUrlSafe } =
    createRedsysSignature(params, params.DS_MERCHANT_ORDER, secretKey);

console.log(merchantParams);
console.log(signatureUrlSafe);
