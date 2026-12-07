import { test as setup } from '@playwright/test'
import { authenticateAdmin, createFixtureClient } from '@wedevelop/e2e'

const AUTH_FILE = 'tests/E2E/.auth/admin.json'

setup('reset fixtures', async ({ request }) => {
  await createFixtureClient().reset(request)
})

setup('authenticate as admin', async ({ page }) => {
  await authenticateAdmin(page, { storageStatePath: AUTH_FILE })
})
