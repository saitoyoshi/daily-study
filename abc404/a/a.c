#include <stdio.h>
#include <stdlib.h>
#include <string.h>

int in(char c, char *s)
{
	int i = 0;
	while (s[i])
	{
		if (c == s[i])
		{
			return 1;
		}
		i++;
	}
	return 0;
}
int main(void)
{
  char s[1024];
  scanf("%s", s);
  for (char c = 'a'; c <= 'z'; c++) {
	if (!in(c, s)) {
		putchar(c);
		putchar('\n');
		return 0;
	}
  }
  return 0;
}
