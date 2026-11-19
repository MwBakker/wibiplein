<template>
    <footer id="footer">
        <div class="footer-content">
            <div class="admin-info">
                <p class="copyright">&copy; 2026 Wibi Plein. Alle rechten voorbehouden.</p>
                <p>Adres: Monierweg 4a, 7741 KT Coevorden</p>
                <p>KvK: 04051747</p>
                <p>BTW: NL 8041 0310 0B01</p>
            </div>
            <div class="container-tile">
                <iframe id="maps-frame" title="Google Maps Locatie Wibi Plein"
                    src="https://maps.google.com/maps?q=Moniersweg%204a%2C%20Coevorden&t=&z=15&ie=UTF8&iwloc=&output=embed"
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
    background-color: rgba(255, 255, 255, 0.85);
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);

    display: flex;
    justify-content: center;
    align-items: center;

    .footer-content {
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
        padding-left: 26%;
        font-size: var(--font-size-base);
        flex-shrink: 0;

        .copyright {
            font-weight: var(--font-weight-bold);
            margin-bottom: 4px;
        }
    }
}

.container-tile {
    width: 45%;
    height: 560px;
    padding: 0;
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

        .footer-content {
            flex-direction: column;
            align-items: flex-start;
        }

        .admin-info {
            padding-left: 8px;
        }
    }

    .container-tile {
        width: 100%;
        height: 280px;
        border-right: solid 2px #1B3b5b;
        border-radius: 8px;
        padding: 0;
    }
}
</style>