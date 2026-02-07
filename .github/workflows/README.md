# CI/CD Workflow Structure

This directory contains the CI/CD pipeline workflows, organized into separate files for each step.

## Workflow Files

### Main Workflow
- **`deploy.yml`** - Main orchestrator workflow that calls all other workflows in sequence

### Step Workflows (Reusable)
- **`1-build.yml`** - Build Docker image
- **`2-sonar-scan.yml`** - Run SonarQube code quality analysis
- **`3-push.yml`** - Push Docker image to GitHub Container Registry
- **`4-deploy.yml`** - Deploy to production VPS

## Workflow Flow

```
Push to master
    ↓
deploy.yml (Main Workflow)
    ↓
┌─────────────────────────────────────┐
│ 1-build.yml                         │
│ - Checkout code                     │
│ - Build Docker image                │
│ - Save as artifact                  │
└──────────────┬──────────────────────┘
               ↓
┌─────────────────────────────────────┐
│ 2-sonar-scan.yml                    │
│ - Run SonarQube scanner            │
│ - Check quality gate               │
│ - ❌ Fail → Stop pipeline          │
│ - ✅ Pass → Continue               │
└──────────────┬──────────────────────┘
               ↓
┌─────────────────────────────────────┐
│ 3-push.yml                          │
│ - Download image artifact           │
│ - Tag image                         │
│ - Push to GHCR                      │
└──────────────┬──────────────────────┘
               ↓
┌─────────────────────────────────────┐
│ 4-deploy.yml                        │
│ - SSH to VPS                        │
│ - Pull code & image                 │
│ - Update services                   │
│ - Run migrations                    │
└─────────────────────────────────────┘
```

## How It Works

1. **Main Workflow (`deploy.yml`)** triggers on push to master
2. Each step is a **reusable workflow** that can be called independently
3. Jobs use `needs:` to enforce execution order
4. Artifacts are automatically shared between jobs in the same workflow run

## Running Individual Workflows

Each workflow can also be triggered independently:

- **Build only**: Push to master (triggers `1-build.yml` directly)
- **Sonar scan only**: Can be triggered manually or via workflow_run
- **Push only**: Can be triggered manually or via workflow_run  
- **Deploy only**: Can be triggered manually or via workflow_run

## Required Secrets

Configure these in GitHub repository settings:

**For Deployment:**
- `VPS_HOST` - VPS IP or domain
- `VPS_USER` - SSH username
- `VPS_SSH_KEY` - Private SSH key

**For Code Quality:**
- `SONAR_TOKEN` - SonarQube authentication token
- `SONAR_HOST_URL` - SonarQube server URL (http://76.13.19.154:9000)

## Benefits of Separate Files

1. **Modularity** - Each step is isolated and can be modified independently
2. **Reusability** - Workflows can be called from other workflows
3. **Maintainability** - Easier to understand and debug each step
4. **Flexibility** - Can trigger individual steps manually if needed
5. **Clarity** - Clear separation of concerns

## Troubleshooting

### Artifact Not Found
- Ensure workflows are called from the same main workflow
- Artifacts are shared within the same workflow run

### Workflow Not Triggering
- Check that `workflow_call` is properly configured
- Verify secrets are set correctly
- Check workflow permissions

### Quality Gate Fails
- Review SonarQube dashboard: http://76.13.19.154:9000/dashboard?id=staffrakho
- Fix code quality issues
- Re-run the workflow
