<?php

use App\Mcp\Servers\FarmLedgerServer;
use Laravel\Mcp\Facades\Mcp;

// Remote MCP endpoint: POST /mcp/farmledger (access is restricted to API-token holders in a later commit).
Mcp::web('/mcp/farmledger', FarmLedgerServer::class);
