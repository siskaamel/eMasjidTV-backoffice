import './bootstrap';

console.log('🔥 APP.JS BERJALAN');

if (window.Echo) {

    console.log('🔥 ECHO TERSEDIA');

    window.Echo.private('masjid.2')
        .listen('.MasjidIdentityUpdated', (e) => {

            console.log('🔥🔥 REVERB BERHASIL:', e);

        });

}