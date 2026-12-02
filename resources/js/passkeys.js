// JavaScript source documentation:
// resources/js/passkeys.js contains client-side application behavior.
import { Passkeys } from '@laravel/passkeys';

window.Passkeys = Passkeys;
window.dispatchEvent(new CustomEvent('passkeys:ready'));
