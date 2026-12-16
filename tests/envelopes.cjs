// Shared die cut, lining and pocket folds. Colours are indexed by product-card.php.
const fs = require('node:fs');
const hues = [
	['#683448','#c99583'], ['#f9f7ef','#acb9a2'], ['#e4dac9','#c09856'],
	['#fafafa','#a5bdd2'], ['#e6d4cc','#d3a9aa']
];
hues.forEach(([paper,lining],i) => {
	const svg = `<svg xmlns="http://www.w3.org/2000/svg" width="280" height="390" viewBox="0 0 280 390">
<defs>
 <linearGradient id="flap" x2="0" y2="1">
  <stop stop-color="#fff" stop-opacity=".32"/><stop offset=".59" stop-color="#fff" stop-opacity="0"/>
  <stop offset=".60" stop-color="#261603" stop-opacity=".14"/><stop offset=".62" stop-color="#37240c" stop-opacity=".04"/><stop offset="1" stop-color="#38230b" stop-opacity=".25"/>
 </linearGradient>
 <linearGradient id="side"><stop stop-color="#190509" stop-opacity=".14"/><stop offset=".85" stop-color="#fff" stop-opacity=".04"/><stop offset="1" stop-color="#28170b" stop-opacity=".05"/></linearGradient>
 <linearGradient id="base" x2=".15" y2="1"><stop stop-color="#fff" stop-opacity=".12"/><stop offset=".82" stop-color="#392421" stop-opacity=".03"/><stop offset="1" stop-color="#190909" stop-opacity=".13"/></linearGradient>
 <pattern id="sprig" width="44" height="56" patternUnits="userSpaceOnUse" patternTransform="rotate(30)">
  <path d="M21 56Q16 34 23 0M20 39Q10 37 6 23Q18 26 20 39M20 22Q33 18 35 7Q24 10 20 22M21 10Q10 8 9 0" stroke="#fff" stroke-width=".8" fill="none"/>
 </pattern>
 <path id="liner" d="M8 193L133 22Q140 12 147 22L272 193L140 307Z"/>
 <path id="wing" d="M280 190Q269 192 260 201L143 310L280 390Z"/>
 <path id="pocket" d="M0 390L109 277Q115 271 125 271H155Q165 271 171 277L280 390Z"/>
</defs>
<path fill="${paper}" d="M0 390V191L126 8Q140 -8 154 8L280 191V390Z"/>
<use href="#liner" fill="${lining}"/>
<use href="#liner" fill="url(#sprig)" opacity="${[0,1,4].includes(i) ? '.32' : '0'}"/>
<use href="#liner" fill="url(#flap)"/>
<g fill="${paper}">
 <use href="#wing" transform="translate(-2 -1)" fill="#2a150c" opacity=".12"/>
 <use href="#wing"/><use href="#wing" fill="url(#side)"/>
 <use href="#wing" transform="translate(280) scale(-1 1)"/>
 <use href="#pocket" transform="translate(0 -2)" fill="#412d20" opacity=".08"/>
 <use href="#pocket"/><use href="#pocket" fill="url(#base)"/>
</g></svg>`;
	fs.writeFileSync(__dirname + '/../blocksy-child/assets/css/envelope-' + i + '.svg', svg + '\n');
});
