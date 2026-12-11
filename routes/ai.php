<?php

use App\Mcp\Servers\FarmLedgerServer;
use Laravel\Mcp\Facades\Mcp;

// Remote MCP endpoint: POST /mcp/farmledger. Only holders of a personal API token get in,
// and every call runs as the token's owner.
Mcp::web('/mcp/farmledger', FarmLedgerServer::class)->middleware(['mcp.token', 'throttle:120,1']);

// Local (stdio) server, started with `php artisan farmledger:mcp` which authenticates the
// FARMLEDGER_TOKEN environment variable first and then runs this handle.
Mcp::local('farmledger', FarmLedgerServer::class);
