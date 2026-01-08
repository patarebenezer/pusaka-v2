const {defineConfig} = require("cypress");
const fs = require("fs");

module.exports = defineConfig({
    component: {
      specPattern: 'src/**/*.cy.js'
    },
    e2e: {
        baseUrl: 'https://staging.impstudio.id/superapp_pusaka',
        chromeWebSecurity: false,
        retries: 2,
        defaultCommandTimeout: 5000,
        watchForFileChanges: true,
        specPattern: 'cypress/integration/**/*.cy.js',

        setupNodeEvents(on, config) {
            on('task', {
                activateCypressEnvFile() {
                    if (fs.existsSync('.env.cypress')) {
                        fs.renameSync('.env', '.env.backup');
                        fs.renameSync('.env.cypress', '.env');
                    }

                    return null;
                },

                activateLocalEnvFile() {
                    if (fs.existsSync('.env.backup')) {
                        fs.renameSync('.env', '.env.cypress');
                        fs.renameSync('.env.backup', '.env');
                    }

                    return null;
                },
            })
        },
    },
});