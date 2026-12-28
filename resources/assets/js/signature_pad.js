// signature_pad ships its browser build inside an ES-module package, so
// import it here and expose it globally for the acceptance page.
import SignaturePad from 'signature_pad';

window.SignaturePad = SignaturePad;
