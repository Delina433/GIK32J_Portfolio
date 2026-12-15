// ====DEL 1: Actions-objekt ====
// Allt sidan kan göra samlas här
//Namnet måste vara exakt som data-js-action i HTML 
const actions = {
    //Action:copy-email (alla siodor på footern)
    "copy-email" (button) {

        //Data: hämta e-postadressen från knappen data-email
        const email = button.dataset.email;

        //kopiera adressen
        navigator.clipboard.writeText(email);

        //Target: hitta rutan med data-ja-target="copy-message" och visa ett meddelande
        //ariel-live="polite" på rutan gör att skärmläsaren läser upp texten
        const message = document.querySelector("[data-js-target='copy-message']");
        message.textContent = 'E-postadressen har kopierats';
    },
     
    //Action: toggle-details (kanpparna på  projekt.html)
    "toggle-details" (button) {
        // Data: vilket projekt gäller det? data-project-id blir projectID i JS
        const projectId = button.dataset.projectId;

        //Taget rätt ruta, med samma project-id som kanppen
        const details = document.querySelector(`[data-js-target="project-details"][data-project-id="${projectId}"]`);

        //Visa eller dölj rutan. Dålt blir synligt och tvärtom
        details.hidden = !details.hidden;
    },
};

//==== DEL 2: En Lyssnare på hela sidan ====
//frågar alla klick. en ny kanpp behöver bara data-js-action i html
// och en funktion med samma namn i action. lyssnaren ändras aldrig.
document.addEventListener('click', (event)=>{

    //Leta uppåt från det man klickade på efter ett element med data-js action
    const button = event.target.closest('[data-js-action]');
    
    if (!button) return; //inte en knapp

    //Action: läs namnet, till exempel "copy-email"
    const actionName = button.dataset.jsAction;

    //kör funktionen med samma namn och skicka med knappen 
    actions[actionName](button);

}); 