from openai import DefaultHttpxClient, OpenAI

from tools import TOOLS, run

client = OpenAI(
    http_client=DefaultHttpxClient(
        proxy='http://buggregator:8080',
        verify=False,  # development only
    ),
)

messages = [{
    'role': 'system',
    'content': 'You help customers of Northwind. '
               'Look the order up before you answer.',
}]


def ask(text):
    messages.append({'role': 'user', 'content': text})
    while True:
        answer = client.chat.completions.create(
            model='gpt-4o-mini', messages=messages, tools=TOOLS,
        ).choices[0].message
        messages.append(answer.to_dict())
        if not answer.tool_calls:
            return answer.content
        for call in answer.tool_calls:
            result = {'role': 'tool', 'tool_call_id': call.id}
            messages.append(result | {'content': run(call.function)})


if __name__ == '__main__':
    while True:
        try:
            print('Bot:', ask(input('You: ')), '\n')
        except (EOFError, KeyboardInterrupt):
            break
