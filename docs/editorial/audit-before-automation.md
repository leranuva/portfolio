# Audit the process before you automate it

**Slug:** audit-before-automation  
**Excerpt:** A practical framework for identifying repeatable work, evaluating integration risks and choosing a small automation pilot.

Automating a confusing process can make its problems happen faster. Before choosing a framework or connecting an API, establish what the workflow is supposed to achieve and where the current effort goes.

## 1. Map one workflow

Start with one recurring activity, such as collecting quote requests or transferring order details between tools. Write down its trigger, inputs, decisions, output and owner. Separate the normal path from exceptions: missing information, duplicate requests, rejected records and cases requiring approval.

If two people describe different versions of the process, agree on the intended behavior before implementation.

## 2. Measure the baseline

Record how often the activity occurs, how long a typical case takes and how frequently it requires rework. As a rough planning estimate, multiply monthly frequency by minutes per occurrence and divide by 60. For example, an illustrative process with 120 occurrences at five minutes each represents ten hours per month of direct handling time. This is a hypothetical calculation, not a client result or a promise of savings.

Include time spent on exceptions, review and maintenance when comparing alternatives.

## 3. Decide what should remain manual

A useful automation has explicit boundaries. Repetitive validation, data transfer and notifications can be candidates, while decisions with significant consequences may need human review. Check who owns the data, which permissions the integration requires and what happens if a service is unavailable.

Avoid building an integration that depends on unrestricted administrator access or silently discards failed requests.

## 4. Pilot the smallest useful change

Define acceptance criteria, test with synthetic data and cover failure paths. Make retries safe, log failures and give the responsible person a clear way to inspect or recover a failed operation. Keep the existing manual process available during the pilot.

Compare the pilot against the baseline. A faster workflow is not a success if it introduces more incorrect records or is difficult to maintain.

## 5. Establish ownership

Document who monitors the workflow, handles exceptions and maintains the integration. Schedule a review after rollout to compare observed effort and reliability with the original goal.

The objective is not to automate everything. It is to remove repetitive work where the business benefit is clear and the result is reliable, supportable and measurable.
