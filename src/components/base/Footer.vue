<template>
    <footer id="footer">
        <div class="footer-content">
            <div class="admin-info">
                <p class="copyright">&copy; 2026 Wibi Plein. Alle rechten voorbehouden.</p>
                <p>Adres: Pleinweg 1, Drenthe</p>
                <p>KvK: 12345678</p>
                <p>BTW: NL123456789B01</p>
            </div>
            <div class="container-tile">
                <iframe id="maps-frame" title="Google Maps Locatie Wibi Plein"
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2436.72828628373!2d6.8!3d52.6!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zNTLCsDM2JzAwLjAiTiA2wrA0OCcwMC4wIkU!5e0!3m2!1snl!2snl!4v1600000000000!5m2!1snl!2snl"
                    width="100%" height="100%" style="border:0;" loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade">
                </iframe>
            </div>
        </div>
    </footer>
</template>

<style scoped lang="scss">
#footer {
    position: relative;
    background-color: rgba(250, 249, 246, 0.9);
    display: flex;
    justify-content: center;
    align-items: center;

    .footer-content {
        max-width: 1280px;
        width: 100%;
        display: flex;
        justify-content: space-between;
        align-items: center;
        color: #1B3b5b;
        font-weight: var(--font-weight-semibold);
        gap: 32px;
    }

    .admin-info {
        display: flex;
        flex-direction: column;
        gap: 6px;
        font-size: var(--font-size-base);
        flex-shrink: 0;

        .copyright {
            font-weight: var(--font-weight-bold);
            margin-bottom: 4px;
        }
    }
}

#maps-frame {
    border-radius: 8px;
}

.container-tile {
    border-right: none;
}

@media (max-width: 768px) {

    #footer {
        padding: 48px 24px 24px 24px;
    }

    .footer-content {
        flex-direction: column;
        align-items: flex-start;
    }

    .container-tile {
        width: 100%;
        border-right: solid 2px #1B3b5b;
        border-radius: 8px;
        padding: 0;
    }
}
</style>