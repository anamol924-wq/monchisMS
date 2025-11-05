function showInfo(title, details, price, buttonText, link, element) {
    const box = document.getElementById('info-box');
    box.style.display = 'block';

    const rect = element.getBoundingClientRect();
    box.style.top = `${rect.top}px`;
    box.style.left = `${rect.right + 10}px`; // Espacio de 10px a la derecha del producto

    document.getElementById('info-title').innerText = title;
    document.getElementById('info-details').innerText = details;
    document.getElementById('info-price').innerText = price;
    document.getElementById('info-agendar').innerText = buttonText;
    document.getElementById('info-agendar').setAttribute('onclick', `window.location.href='${link}'`);
}