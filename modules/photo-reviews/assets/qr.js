( function () {
	'use strict';
	Array.prototype.forEach.call( document.querySelectorAll( '.sg-review-qr' ), function ( box ) {
		var code = window.qrcode( 0, 'M' );
		code.addData( box.getAttribute( 'data-url' ) );
		code.make();
		var img = document.createElement( 'img' );
		img.src = code.createDataURL( 4, 8 );
		img.alt = 'QR';
		img.style.maxWidth = '100%';
		box.appendChild( img );
	} );
}() );
