# Batoi AIF Integration

## Boundary

Batoi AIF is the AI execution layer for applications. Enable the bundled
autoloader with `RAD_APP_AIF_ENABLED=1` in the deployment environment. RAD Admin
does not expose AI code assistance or AI provider setup in either profile.

The RAD adapter is under `rad/vendor/batoi/aif/src/Rad/`:

- `RadAifConfig` loads and resolves RAD AI profiles.
- `RadAifService` exposes RAD-oriented chat, completion, vision, and embedding
  operations backed by `AifGateway`.
- `RadCodeAssistService` handles RAD code suggestion prompts.
- `RadApiGatewayService` handles configured RAD AI API endpoints.
- `RadSuggestionClient` supports RAD Admin patch-generation flows.

## Configuration

Manage local provider settings in `rad/config/ai-config.php` as part of
deployment. This file is ignored by Git. The default adapter is
OpenAI-compatible and supports Responses and Chat Completions endpoints.

Execution requires deployment enablement and an application request. AI API
endpoints return an unavailable response when the library is disabled.

## Additional Providers

Claude, Gemini, Azure OpenAI, and other providers must be added to Batoi AIF as
provider adapters implementing its contracts. Provider-specific clients must
not be added under `rad/core/`, `rad/admin/`, application microservices, or RAD
helper classes.
