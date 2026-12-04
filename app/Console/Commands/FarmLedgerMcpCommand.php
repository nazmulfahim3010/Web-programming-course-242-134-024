<?php

namespace App\Console\Commands;

use App\Models\ApiToken;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\Console\Attribute\AsCommand;

/**
 * Runs the FarmLedger MCP server over stdio (for Claude Desktop / Claude Code on the same machine).
 * The farmer is identified by the same personal API token used for the web endpoint, passed in the
 * FARMLEDGER_TOKEN environment variable, so the tools only ever see that farmer's data.
 */
#[AsCommand(name: 'farmledger:mcp', description: 'Run the FarmLedger MCP server over stdio (needs FARMLEDGER_TOKEN)')]
class FarmLedgerMcpCommand extends Command
{
    public function handle(): int
    {
        $plain = (string) getenv('FARMLEDGER_TOKEN');
        $token = $plain !== '' ? ApiToken::findByPlain($plain) : null;

        if (! $token) {
            // stdout is reserved for the MCP protocol, so report problems on stderr
            fwrite(STDERR, "FarmLedger MCP: set FARMLEDGER_TOKEN to a valid API token (create one under 'AI assistant' in the web app).\n");

            return self::FAILURE;
        }

        $token->forceFill(['last_used_at' => now()])->saveQuietly();
        Auth::setUser($token->user);

        return $this->call('mcp:start', ['handle' => 'farmledger']);
    }
}
