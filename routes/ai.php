<?php

use App\Mcp\Servers\FarmLedgerServer;
use Laravel\Mcp\Facades\Mcp;

// Remote MCP endpoint: POST /mcp/farmledger. Only holders of a personal API token get in,
// and every call runs as the token's owner.
Mcp::web('/mcp/farmledger', FarmLedgerServer::class)->middleware('mcp.token');
